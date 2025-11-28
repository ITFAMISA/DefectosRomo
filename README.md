# Sistema de Registro de Defectos

Aplicación web full-stack desarrollada en PHP 8, MySQL y Tailwind CSS para el registro y control de defectos por parte de supervisores.

## Requisitos

- PHP 8.1 o superior con extensiones `pdo_mysql`, `mbstring`, `json`
- Servidor web (Apache, Nginx) configurado para servir `index.php`
- MySQL 8 o MariaDB compatible

## Instalación

1. Clona el repositorio y ubica el proyecto en el directorio raíz del servidor web.
2. Configura el archivo `.env` (incluido) con los datos de tu base de datos y la ruta al archivo JSON de empleados.
3. Crea la base de datos y carga la estructura y datos iniciales:

   ```bash
   mysql -u usuario -p registro_defectos < db/schema.sql
   mysql -u usuario -p registro_defectos < db/inserts.sql
   ```

4. Asegúrate de que el archivo `DatosEmpleados.json` del sistema legacy se encuentre en la ruta indicada en `AUTH_JSON_PATH`. Por defecto se incluye una copia en `storage/DatosEmpleados.json`.

## Credenciales de prueba

El archivo JSON de ejemplo contiene un supervisor con número de ficha `3001`. Puedes utilizarlo para iniciar sesión y probar el flujo completo.

## Arquitectura

- `index.php`: Punto de entrada y enrutador sencillo.
- `src/config`: Configuración y conexión a la base de datos.
- `src/controllers`: Controladores MVC.
- `src/models`: Modelos de acceso a datos.
- `src/views`: Vistas con Tailwind CSS.
- `public/js` y `public/css`: Recursos estáticos.
- `db`: Archivos SQL con estructura e inserts.

## Funcionalidades destacadas

- Autenticación de supervisores leyendo archivo JSON configurado.
- Matriz dinámica de defectos por clasificación y empleado con totales automáticos.
- Validaciones en frontend y backend (cantidades, fecha, turno, empleados autorizados).
- Resumen en tiempo real antes de guardar y generación de historial con detalles.
- Diseño responsivo y accesible con Tailwind CSS y animaciones suaves.

## Notas

- El proyecto no requiere compilación de assets gracias al uso del CDN de Tailwind CSS.
- Todas las cadenas de la interfaz se encuentran en español según la especificación del ticket.
- Se implementa protección CSRF mediante tokens por sesión para solicitudes POST.
- Se recomienda servir la aplicación sobre HTTPS si se despliega en producción.
