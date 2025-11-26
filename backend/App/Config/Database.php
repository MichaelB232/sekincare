<?php

namespace App\Config;

class Database
{
    private static ?\PDO $pdo = null;
    public static function connect(): \PDO
    {
        if (self::$pdo == null) {
            $host = "localhost";
            $db_name = "skincare_db";
            $user = "root";
            $pw = "";
            $dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";
            self::$pdo = new \PDO($dsn, $user, $pw, [

                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,

                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,

            ]);
        }

        return self::$pdo;
    }
}
