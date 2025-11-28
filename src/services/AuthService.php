<?php

namespace App\Services;

use App\Config\Config;

class AuthService
{
    private string $jsonPath;
    private ?array $cache = null;

    public function __construct(?string $path = null)
    {
        $configPath = $path ?? Config::get('AUTH_JSON_PATH', 'storage/DatosEmpleados.json');
        $this->jsonPath = $this->resolvePath($configPath);
    }

    public function validateSupervisor(int $numeroFicha): array
    {
        $empleado = $this->findEmployeeByNumero($numeroFicha);
        if (!$empleado) {
            throw new AuthException('El número de ficha no existe en el sistema.');
        }

        $estatus = strtoupper(trim($empleado['ESTATUS'] ?? ''));
        if ($estatus !== 'A') {
            throw new AuthException('El empleado no se encuentra activo.');
        }

        $puesto = strtoupper($empleado['NOMBRE_PUESTO'] ?? '');
        if (!str_contains($puesto, 'SUPERVISOR')) {
            throw new AuthException('El número de ficha no corresponde a un supervisor.');
        }

        return $empleado;
    }

    public function findEmployeeByNumero(int $numeroFicha): ?array
    {
        $empleados = $this->loadEmployees();
        foreach ($empleados as $empleado) {
            if ((int)($empleado['NUMERO'] ?? 0) === $numeroFicha) {
                return $empleado;
            }
        }

        return null;
    }

    public function loadEmployees(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        if (!is_file($this->jsonPath)) {
            throw new AuthException('No se encontró el archivo de autenticación en la ruta configurada.');
        }

        $contents = file_get_contents($this->jsonPath);
        $decoded = json_decode($contents, true);
        if (!is_array($decoded)) {
            throw new AuthException('El archivo de autenticación no contiene un JSON válido.');
        }

        $this->cache = $decoded;
        return $this->cache;
    }

    private function resolvePath(string $path): string
    {
        $normalized = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $path);

        // Si es ruta Windows absoluta con letra de unidad, intentar directamente
        if (preg_match('/^[A-Za-z]:'.DIRECTORY_SEPARATOR.'/', $normalized)) {
            return $normalized;
        }

        if (str_starts_with($normalized, DIRECTORY_SEPARATOR)) {
            return $normalized;
        }

        return rtrim(BASE_PATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($normalized, DIRECTORY_SEPARATOR);
    }
}
