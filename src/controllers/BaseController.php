<?php

namespace App\Controllers;

use App\Config\Config;

abstract class BaseController
{
    protected function render(string $view, array $params = [], ?string $title = null): void
    {
        $viewPath = BASE_PATH . '/src/views/' . $view . '.php';
        if (!is_file($viewPath)) {
            throw new \RuntimeException("La vista {$view} no existe");
        }

        extract($params, EXTR_OVERWRITE);
        $pageTitle = $title;

        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        include BASE_PATH . '/src/views/layout.php';
    }

    protected function redirect(string $route, array $params = []): void
    {
        $query = $params ? ('?' . http_build_query($params)) : '';
        $url = 'index.php?route=' . $route . $query;
        header('Location: ' . $url);
        exit;
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['supervisor_id'])) {
            $this->redirect('login');
        }
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getSupervisorId(): int
    {
        return (int)($_SESSION['supervisor_id'] ?? 0);
    }

    protected function getSupervisorSession(): ?array
    {
        return $_SESSION['supervisor'] ?? null;
    }

    protected function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function isValidCsrfToken(?string $token): bool
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        if (!$token || !$sessionToken) {
            return false;
        }

        return hash_equals($sessionToken, (string)$token);
    }

    protected function requireValidCsrfToken(?string $token): void
    {
        if (!$this->isValidCsrfToken($token)) {
            $this->json(['message' => 'Token de seguridad inválido o expirado.'], 419);
        }
    }
}
