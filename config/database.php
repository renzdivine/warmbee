<?php
class Database {
    /*
    private static ?PDO $instance = null;
    private string $username = 'root';
    private int    $port     = 3306;
    private string $charset  = 'utf8mb4';
    private string $host     = '127.0.0.1';
    private string $dbname   = 'warmbee_db';
    */
    private string $host     = 'localhost';
    private string $username = 'u536627044_warmbee_db';
    private string $password = 'WarmBee123';
    private string $dbname   = 'u536627044_warmbee_db';
    
    public function connect():mysqli 
    {
        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );
    }
    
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