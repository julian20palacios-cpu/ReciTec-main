<?php
require_once __DIR__ . '/config.php';

function getDatabaseConnection(): ?PDO
{
    try {
        //dsn guarda las boludeces de la base de datos
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        
        //esto son configuraciones para q la conexion este bien y no tire errores
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        //pdo es el puente entre la base y php es corte una llave
        return new PDO($dsn, DB_USER, DB_PASSWORD, $opciones);
    } catch (PDOException $e) {//si tira error
        error_log('ReciTec: no se pudo conectar a la base de datos. ' . $e->getMessage());
        return null;
    }
}
