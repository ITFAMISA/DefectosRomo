<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Defecto
{
    public static function getByClasificacion(int $clasificacionId): array
    {
        $sql = 'SELECT * FROM defectos WHERE clasificacion_id = :clasificacion_id ORDER BY orden ASC, nombre ASC';
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute(['clasificacion_id' => $clasificacionId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllGrouped(): array
    {
        $sql = 'SELECT * FROM defectos ORDER BY clasificacion_id ASC, orden ASC';
        $stmt = Database::getConnection()->query($sql);
        $grouped = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $grouped[(int)$row['clasificacion_id']][] = $row;
        }

        return $grouped;
    }

    public static function mapById(): array
    {
        $sql = 'SELECT * FROM defectos';
        $stmt = Database::getConnection()->query($sql);
        $map = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $map[(int)$row['id']] = $row;
        }

        return $map;
    }

    public static function exists(int $defectoId): bool
    {
        $stmt = Database::getConnection()->prepare('SELECT 1 FROM defectos WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $defectoId]);
        return (bool)$stmt->fetchColumn();
    }
}
