# ReciTec

Proyecto base funcional para un MVP de diagnóstico de residuos electrónicos.

## Cómo correrlo localmente

1. Desde la raíz del proyecto, levantá el servidor PHP:
   php -S localhost:8000
2. Abrí la siguiente URL en el navegador:
   http://localhost:8000/frontend/index.html
3. Completá el formulario y enviá la solicitud.

La API del backend responde con JSON y, si no hay base de datos disponible o Python no está instalado, usa un fallback local para devolver un resultado válido y permitir probar el flujo completo.

## Estructura

- frontend/index.html: formulario principal
- frontend/js/app.js: lógica del cliente
- frontend/procesar.php: endpoint que recibe el formulario
- backend/conexion.php: conexión a DB con fallback seguro
- backend/models/dispositivos.php: modelo de ejemplo
- mock_ia.py: simulador de IA
