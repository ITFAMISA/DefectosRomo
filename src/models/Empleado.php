<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Empleado
{
    public static function findByNumero(int $numero): ?array
    {
        $sql = 'SELECT * FROM empleados WHERE numero = :numero LIMIT 1';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['numero' => $numero]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM empleados WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public static function create(array $data): int
    {
        $sql = 'INSERT INTO empleados (numero, nombres, apellido_paterno, apellido_materno, fecha_ingreso, estatus, nombre_puesto, supervisor_id) 
                VALUES (:numero, :nombres, :apellido_paterno, :apellido_materno, :fecha_ingreso, :estatus, :nombre_puesto, :supervisor_id)';

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([
            'numero' => $data['numero'],
            'nombres' => mb_strtoupper($data['nombres']),
            'apellido_paterno' => mb_strtoupper($data['apellido_paterno']),
            'apellido_materno' => mb_strtoupper($data['apellido_materno'] ?? ''),
            'fecha_ingreso' => $data['fecha_ingreso'] ?? null,
            'estatus' => $data['estatus'] ?? 'A',
            'nombre_puesto' => mb_strtoupper($data['nombre_puesto']),
            'supervisor_id' => $data['supervisor_id'] ?? null,
        ]);

        return (int)Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $sql = 'UPDATE empleados SET nombres = :nombres, apellido_paterno = :apellido_paterno, apellido_materno = :apellido_materno,
                fecha_ingreso = :fecha_ingreso, estatus = :estatus, nombre_puesto = :nombre_puesto WHERE id = :id';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'nombres' => mb_strtoupper($data['nombres']),
            'apellido_paterno' => mb_strtoupper($data['apellido_paterno']),
            'apellido_materno' => mb_strtoupper($data['apellido_materno'] ?? ''),
            'fecha_ingreso' => $data['fecha_ingreso'] ?? null,
            'estatus' => $data['estatus'] ?? 'A',
            'nombre_puesto' => mb_strtoupper($data['nombre_puesto']),
        ]);
    }

    public static function ensureFromAuth(array $authData): array
    {
        $numero = (int)$authData['NUMERO'];
        $payload = [
            'numero' => $numero,
            'nombres' => $authData['NOMBRES'] ?? '',
            'apellido_paterno' => $authData['APELLIDO_PATERNO'] ?? '',
            'apellido_materno' => $authData['APELLIDO_MATERNO'] ?? '',
            'fecha_ingreso' => $authData['FECHA_INGRESO'] ?? null,
            'estatus' => $authData['ESTATUS'] ?? 'A',
            'nombre_puesto' => $authData['NOMBRE_PUESTO'] ?? '',
        ];

        $existing = self::findByNumero($numero);
        if ($existing) {
            self::update((int)$existing['id'], $payload);
            return self::findById((int)$existing['id']);
        }

        $id = self::create($payload);
        return self::findById($id);
    }

    public static function getSubordinates(int $supervisorId): array
    {
        $sql = 'SELECT * FROM empleados WHERE supervisor_id = :supervisor_id AND estatus = "A" ORDER BY nombres ASC, apellido_paterno ASC';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['supervisor_id' => $supervisorId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function countActiveSubordinates(int $supervisorId): int
    {
        $sql = 'SELECT COUNT(*) AS total FROM empleados WHERE supervisor_id = :supervisor_id AND estatus = "A"';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['supervisor_id' => $supervisorId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int)($row['total'] ?? 0);
    }

    public static function fullName(array $empleado): string
    {
        $parts = [
            mb_convert_case($empleado['nombres'] ?? '', MB_CASE_TITLE, 'UTF-8'),
            mb_convert_case($empleado['apellido_paterno'] ?? '', MB_CASE_TITLE, 'UTF-8'),
            mb_convert_case($empleado['apellido_materno'] ?? '', MB_CASE_TITLE, 'UTF-8'),
        ];

        return trim(preg_replace('/\s+/', ' ', implode(' ', array_filter($parts))));
    }

    public static function getActiveEmployeesForSupervisor(int $supervisorId): array
    {
        $subordinates = self::getSubordinates($supervisorId);
        if (!empty($subordinates)) {
            return $subordinates;
        }

        // Si no hay empleados asignados explícitamente, retornar todos los activos (no supervisores) distintos del propio supervisor
        $sql = "SELECT * FROM empleados WHERE estatus = 'A' AND id <> :supervisor_id AND (supervisor_id IS NULL OR supervisor_id = :supervisor_id) AND nombre_puesto NOT LIKE '%SUPERVISOR%' ORDER BY nombres ASC, apellido_paterno ASC";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['supervisor_id' => $supervisorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getValidEmployeeIdsForSupervisor(int $supervisorId): array
    {
        $empleados = self::getActiveEmployeesForSupervisor($supervisorId);
        return array_map(static fn ($empleado) => (int)$empleado['id'], $empleados);
    }

    public static function belongsToSupervisor(int $empleadoId, int $supervisorId): bool
    {
        $sql = 'SELECT 1 FROM empleados WHERE id = :empleado_id AND (supervisor_id = :supervisor_id OR id = :supervisor_id) LIMIT 1';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([
            'empleado_id' => $empleadoId,
            'supervisor_id' => $supervisorId,
        ]);

        return (bool)$stmt->fetchColumn();
    }
}
