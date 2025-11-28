<?php
declare(strict_types=1);

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

define('BASE_PATH', __DIR__);
if (!defined('APP_VERSION')) {
    define('APP_VERSION', '1.0.0');
}

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/src/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

use App\Config\Config;
use App\Controllers\HistorialController;
use App\Controllers\LoginController;
use App\Controllers\RegistroController;

Config::loadEnv(BASE_PATH . '/.env');
$timezone = Config::get('TIMEZONE', 'UTC');
if (!empty($timezone)) {
    date_default_timezone_set($timezone);
}

$route = $_GET['route'] ?? null;
$route = $route ?: (!empty($_SESSION['supervisor_id']) ? 'dashboard' : 'login');

switch ($route) {
    case 'login':
        (new LoginController())->showLogin();
        break;

    case 'authenticate':
        (new LoginController())->authenticate();
        break;

    case 'logout':
        (new LoginController())->logout();
        break;

    case 'dashboard':
        (new RegistroController())->dashboard();
        break;

    case 'registro/guardar':
        (new RegistroController())->guardar();
        break;

    case 'api/empleados':
        (new RegistroController())->empleadosJson();
        break;

    case 'api/defectos':
        (new RegistroController())->defectosJson();
        break;

    case 'historial':
        (new HistorialController())->index();
        break;

    case 'historial/detalle':
        (new HistorialController())->detalle();
        break;

    default:
        http_response_code(404);
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>No encontrado</title><link rel="stylesheet" href="https://cdn.tailwindcss.com"></head><body class="min-h-screen grid place-content-center bg-slate-100 text-slate-600"><div class="bg-white px-10 py-8 rounded-3xl shadow-xl text-center"><h1 class="text-3xl font-bold text-slate-800 mb-4">404</h1><p>Página no encontrada.</p><a href="index.php" class="mt-6 inline-block text-primario font-semibold">Ir al inicio</a></div></body></html>';
        break;
}
