<?php

namespace App\Core;

use \PDO;
use \PDOException;

class Database
{
    // public PDO $pdo;
    private static $instance = null;

    public static function connect()
    {
        $config = require_once __DIR__ . '/../../config/db.php';
        $dsn = $config['db']['dsn'] ?? '';
        $user = $config['db']['user'] ?? '';
        $password = $config['db']['password'] ?? '';

        if(!self::$instance) {
            try {
                self::$instance = new PDO($dsn, $user, $password);

                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                // Log error or handle gracefully
                // For now, we will not die, allowing the app to run without DB
                echo "Database connection failed: " . $e->getMessage(); 
            }
        }

        return self::$instance;
    }

    private function __construct()
    {
        // private constructor to prevent direct instantiation
    }

    private function __clone()
    {
        // prevent cloning
    }
}
