<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../backend/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido.']);
    exit;
}

$tipo = trim((string) ($_POST['tipo-dispositivo'] ?? ''));
$marcaModelo = trim((string) ($_POST['marca-modelo'] ?? ''));
$antiguedad = trim((string) ($_POST['antiguedad'] ?? ''));
$estado = trim((string) ($_POST['estado-equipo'] ?? ''));
$detalles = trim((string) ($_POST['detalles-problema'] ?? ''));

if ($tipo === '' || $marcaModelo === '' || $antiguedad === '' || $estado === '') {
    echo json_encode(['error' => 'Faltan datos obligatorios.']);
    exit;
}

$pdo = getDatabaseConnection();
if ($pdo) {
    try {
        require_once __DIR__ . '/../backend/models/dispositivos.php';
        $dispositivo = new Dispositivo($pdo);
        $dispositivo->setTipo($tipo);
        $dispositivo->setMarca($marcaModelo);
        $dispositivo->setAnio((int) $antiguedad);
        $dispositivo->setEstado_estetico($estado);
        $dispositivo->setFalla_observada($detalles);
        $dispositivo->setID_usuario(null);
        $dispositivo->setNro_serie(null);
        $dispositivo->setFoto(null);
        $dispositivo->setTiempo_desuso(null);
        $dispositivo->setMotivo_desuso(null);
        $dispositivo->setPerifericos(null);
        $dispositivo->setPreferencia_destino(null);
        $dispositivo->setNotas(null);
        $dispositivo->setEstado_proceso('pendiente');
        $dispositivo->guardarDispositivo();
    } catch (Throwable $e) {
        error_log('ReciTec: error al guardar dispositivo. ' . $e->getMessage());
    }
}

function getPythonBinary(): ?string
{
    $candidatos = ['python3', 'python', 'py'];
    foreach ($candidatos as $candidato) {
        $comando = ($candidato === 'py') ? 'py -3 --version 2>NUL' : $candidato . ' --version 2>NUL';
        $salida = shell_exec($comando);
        if (is_string($salida) && trim($salida) !== '') {
            return $candidato;
        }
    }
    return null;
}

function buildFallbackResponse(string $tipo, string $marcaModelo, string $antiguedad, string $estado, string $detalles): array
{
    $tipoTexto = 'dispositivo';
    switch ($tipo) {
        case 'celular':
            $tipoTexto = 'celular';
            break;
        case 'notebook':
            $tipoTexto = 'notebook';
            break;
        case 'pc-escritorio':
            $tipoTexto = 'PC de escritorio';
            break;
        case 'monitor':
            $tipoTexto = 'monitor';
            break;
        case 'periferico':
            $tipoTexto = 'periférico';
            break;
    }

    $estadoTexto = 'requiere revisión';
    switch ($estado) {
        case 'funciona-perfecto':
            $estadoTexto = 'funciona correctamente';
            break;
        case 'enciende-con-fallas':
            $estadoTexto = 'presenta fallas pero aún puede reutilizarse';
            break;
        case 'no-enciende-roto':
            $estadoTexto = 'está dañado o sin funcionamiento';
            break;
    }

    $impacto = 'Reciclar este ' . $tipoTexto . ' evita contaminar el suelo y permite recuperar materiales reutilizables.';
    $recomendacion = 'Se recomienda llevar el ' . $tipoTexto . ' a un centro de reciclaje o punto de recolección autorizado.';

    if ((int) $antiguedad >= 7 || $estado === 'no-enciende-roto') {
        $recomendacion = 'La antigüedad y el estado del equipo indican que lo más apropiado es reciclarlo en un punto de recolección especial para RAEE.';
    } elseif ($estado === 'funciona-perfecto') {
        $recomendacion = 'El equipo aún puede reutilizarse o donarse; si no se usa, preferí un centro de reciclaje o reventa responsable.';
    }

    if ($detalles !== '') {
        $recomendacion .= ' Además, tomá nota del detalle registrado: ' . $detalles . '.';
    }

    return [
        'recomendacion' => $recomendacion,
        'impacto' => $impacto,
        'valor' => max(500, (int) $antiguedad * 150 + 300),
        'estado' => $estadoTexto,
        'marca_modelo' => $marcaModelo,
    ];
}

$pythonBin = getPythonBinary();
$resultadoIA = null;

if ($pythonBin !== null) {
    $tipoPython = escapeshellarg($tipo);
    $marcaPython = escapeshellarg($marcaModelo);
    $antiguedadPython = escapeshellarg($antiguedad);
    $estadoPython = escapeshellarg($estado);
    $detallesPython = escapeshellarg($detalles);

    $rutaPython = __DIR__ . '/../mock_ia.py';
    $comando = $pythonBin === 'py'
        ? 'py -3 ' . escapeshellarg($rutaPython) . ' ' . $tipoPython . ' ' . $marcaPython . ' ' . $antiguedadPython . ' ' . $estadoPython . ' ' . $detallesPython
        : $pythonBin . ' ' . escapeshellarg($rutaPython) . ' ' . $tipoPython . ' ' . $marcaPython . ' ' . $antiguedadPython . ' ' . $estadoPython . ' ' . $detallesPython;

    $salida = shell_exec($comando);
    $resultadoIA = json_decode((string) $salida, true);
}

if (!is_array($resultadoIA)) {
    $resultadoIA = buildFallbackResponse($tipo, $marcaModelo, (int) $antiguedad, $estado, $detalles);
}

echo json_encode($resultadoIA, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
