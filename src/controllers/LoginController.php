<?php

namespace App\Controllers;

use App\Models\Empleado;
use App\Services\AuthException;
use App\Services\AuthService;
use DateTime;

class LoginController extends BaseController
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['supervisor_id'])) {
            $this->redirect('dashboard');
        }

        $error = $_SESSION['login_error'] ?? null;
        $lastNumero = $_SESSION['last_numero'] ?? '';
        unset($_SESSION['login_error'], $_SESSION['last_numero']);

        $this->render('login', [
            'error' => $error,
            'lastNumero' => $lastNumero,
            'hoy' => (new DateTime())->format('d/m/Y'),
            'csrfToken' => $this->getCsrfToken(),
        ], 'Iniciar sesión');
    }

    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!$this->isValidCsrfToken($token)) {
            $_SESSION['login_error'] = 'La sesión de seguridad expiró. Intenta nuevamente.';
            $this->redirect('login');
        }

        $numero = trim($_POST['numero'] ?? '');
        $_SESSION['last_numero'] = $numero;

        if ($numero === '' || !ctype_digit($numero) || strlen($numero) > 6) {
            $_SESSION['login_error'] = 'Ingresa un número de ficha válido.';
            $this->redirect('login');
        }

        $numeroFicha = (int)$numero;
        $authService = new AuthService();

        try {
            $empleadoAuth = $authService->validateSupervisor($numeroFicha);
        } catch (AuthException $exception) {
            $_SESSION['login_error'] = $exception->getMessage();
            $this->redirect('login');
        }

        $supervisor = Empleado::ensureFromAuth($empleadoAuth);
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['supervisor_id'] = (int)$supervisor['id'];
        $_SESSION['supervisor'] = [
            'id' => (int)$supervisor['id'],
            'numero' => (int)$supervisor['numero'],
            'nombre' => Empleado::fullName($supervisor),
            'puesto' => mb_convert_case($supervisor['nombre_puesto'] ?? '', MB_CASE_TITLE, 'UTF-8'),
            'fecha_ingreso' => $supervisor['fecha_ingreso'] ?? null,
        ];

        unset($_SESSION['last_numero']);
        $this->setFlash('success', 'Inicio de sesión exitoso.');
        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['flash'] = ['type' => 'info', 'message' => 'Sesión cerrada correctamente.'];
        $this->redirect('login');
    }
}
