<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Clasificacion
{
    public static function all(): array
    {
        $sql = 'SELECT * FROM clasificaciones ORDER BY id ASC';
        $stmt = Database::getConnection()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM clasificaciones WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }
}
