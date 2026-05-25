<?php
class Database {
    private static ?PDO $instance = null;
    private string $host     = '127.0.0.1';
    private string $dbname   = 'warmbee_db';
    private string $username = 'root';
    private string $password = '';
    private string $charset  = 'utf8mb4';
    private int    $port     = 3306;
    private function __construct() {}
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $db  = new self();
            $dsn = "mysql:host={$db->host};port={$db->port};dbname={$db->dbname};charset={$db->charset}";
            $opt = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            self::$instance = new PDO($dsn, $db->username, $db->password, $opt);
            self::$instance->exec("SET time_zone = '+08:00';");
        }
        return self::$instance;
    }
}