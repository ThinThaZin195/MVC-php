<?php

class Database
{
    public static function connect($config)
    {
        try {
            require_once __DIR__ . '/Database.php';
            $pdo = new PDO("mysql:host=$config[host];dbname=$config[dbname]", $config['username'], $config['password']);
            return $pdo;
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}
