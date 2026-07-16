<?php
namespace App\Core;
use PDO;
use PDOException;

class Db {
    static $pdo;

    static function get() {
        if (!self::$pdo) {
            $c = require __DIR__ . '/../../config.php';
            foreach ($c['hosts'] as $host) {
                $dsn = "mysql:host={$host};dbname={$c['db']};charset=utf8";
                try {
                    self::$pdo = new PDO($dsn, $c['user'], $c['pass']);
                    break;
                } catch (PDOException $e) {
                    self::$pdo = null;
                }
            }
            if (!self::$pdo) {
                die('Database is not available. Start MySQL and import install.sql');
            }
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$pdo;
    }
}
