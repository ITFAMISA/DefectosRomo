<?php

namespace App\Models;

use App\Config\Database;
use DateTime;
use PDO;
use RuntimeException;

class Registro
{
    public static function guardar(int $supervisorId, string $fecha, int $turno, array $detalles): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $registroStmt = $pdo->prepare('INSERT INTO registros (supervisor_id, fecha, turno) VALUES (:supervisor_id, :fecha, :turno)');
            $registroStmt->execute([
                'supervisor_id' => $supervisorId,
                'fecha' => $fecha,
                'turno' => $turno,
            ]);

            $registroId = (int)$pdo->lastInsertId();

            $detalleStmt = $pdo->prepare('INSERT INTO registro_defectos (registro_id, empleado_id, defecto_id, cantidad) VALUES (:registro_id, :empleado_id, :defecto_id, :cantidad)');

            foreach ($detalles as $detalle) {
                if ((int)$detalle['cantidad'] <= 0) {
                    continue;
                }

                $detalleStmt->execute([
                    'registro_id' => $registroId,
                    'empleado_id' => $detalle['empleado_id'],
                    'defecto_id' => $detalle['defecto_id'],
                    'cantidad' => $detalle['cantidad'],
                ]);
            }

            $pdo->commit();
            return $registroId;
        } catch (\Throwable $exception) {
            $pdo->rollBack();
            throw $exception;
        }
    }

    public static function getHistorialBySupervisor(int $supervisorId, array $filters = []): array
    {
        $selectExtra = '';
        $having = '';
        $params = [
            ':supervisor_id' => $supervisorId,
        ];

        if (!empty($filters['clasificacion_id'])) {
            $selectExtra = ', SUM(CASE WHEN c.id = :clasificacion_id THEN 1 ELSE 0 END) AS coincidencias';
            $params[':clasificacion_id'] = (int)$filters['clasificacion_id'];
        }

        $sql = "SELECT r.id, r.fecha, r.turno, r.created_at,
                       COALESCE(SUM(rd.cantidad), 0) AS total_defectos,
                       GROUP_CONCAT(DISTINCT c.nombre ORDER BY c.nombre SEPARATOR ', ') AS clasificaciones
                       {$selectExtra}
                FROM registros r
                LEFT JOIN registro_defectos rd ON rd.registro_id = r.id
                LEFT JOIN defectos d ON d.id = rd.defecto_id
                LEFT JOIN clasificaciones c ON c.id = d.clasificacion_id
                WHERE r.supervisor_id = :supervisor_id";

        if (!empty($filters['fecha_desde'])) {
            $sql .= ' AND r.fecha >= :fecha_desde';
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }

        if (!empty($filters['fecha_hasta'])) {
            $sql .= ' AND r.fecha <= :fecha_hasta';
            $params[':fecha_hasta'] = $filters['fecha_hasta'];
        }

        if (!empty($filters['turno'])) {
            $sql .= ' AND r.turno = :turno';
            $params[':turno'] = (int)$filters['turno'];
        }

        $sql .= ' GROUP BY r.id ORDER BY r.fecha DESC, r.created_at DESC';

        if (!empty($filters['clasificacion_id'])) {
            $having = ' HAVING coincidencias > 0';
            $sql .= $having;
        }

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerRegistro(int $registroId, int $supervisorId): array
    {
        $stmt = Database::getConnection()->prepare('SELECT r.*, e.numero, e.nombres, e.apellido_paterno, e.apellido_materno, e.nombre_puesto
            FROM registros r
            INNER JOIN empleados e ON e.id = r.supervisor_id
            WHERE r.id = :registro_id AND r.supervisor_id = :supervisor_id
            LIMIT 1');
        $stmt->execute([
            'registro_id' => $registroId,
            'supervisor_id' => $supervisorId,
        ]);
        $registro = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$registro) {
            throw new RuntimeException('Registro no encontrado o sin permisos.');
        }

        return $registro;
    }

    public static function obtenerDetalle(int $registroId): array
    {
        $sql = 'SELECT rd.cantidad, d.id AS defecto_id, d.nombre AS defecto, d.descripcion_corta,
                       c.id AS clasificacion_id, c.nombre AS clasificacion, c.color_hex, c.text_color_hex,
                       e.id AS empleado_id, e.numero, e.nombres, e.apellido_paterno, e.apellido_materno
                FROM registro_defectos rd
                INNER JOIN defectos d ON d.id = rd.defecto_id
                INNER JOIN clasificaciones c ON c.id = d.clasificacion_id
                INNER JOIN empleados e ON e.id = rd.empleado_id
                WHERE rd.registro_id = :registro_id
                ORDER BY c.id ASC, d.orden ASC, e.nombres ASC, e.apellido_paterno ASC';

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['registro_id' => $registroId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function resumenPorEmpleado(int $registroId): array
    {
        $sql = 'SELECT e.id AS empleado_id, e.numero, e.nombres, e.apellido_paterno, e.apellido_materno,
                       SUM(rd.cantidad) AS total
                FROM registro_defectos rd
                INNER JOIN empleados e ON e.id = rd.empleado_id
                WHERE rd.registro_id = :registro_id
                GROUP BY e.id
                ORDER BY total DESC';

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['registro_id' => $registroId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
