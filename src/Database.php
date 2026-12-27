<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Database
{
    public static function connect(string $dsn): PDO
    {
        $pdo = new PDO($dsn, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS taches (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                titre TEXT NOT NULL,
                terminee INTEGER NOT NULL DEFAULT 0
            )'
        );

        return $pdo;
    }
}
