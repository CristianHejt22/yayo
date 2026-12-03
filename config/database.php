<?php
// config/database.php

class Database {
    private static $sharedConn = null;
    private $host;
    private $port;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $this->host     = getenv('DB_HOST') ?: 'localhost';
        $this->port     = getenv('DB_PORT') ?: '3306';
        $this->db_name  = getenv('DB_NAME') ?: 'tienda_calzado';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
    }

    public function getConnection() {
        if (self::$sharedConn !== null) {
            $this->conn = self::$sharedConn;
            return $this->conn;
        }

        $this->conn = null;
        try {
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $sslCa = getenv('DB_SSL_CA');
            if ($sslCa && defined('PDO::MYSQL_ATTR_SSL_CA')) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
            }

            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            self::$sharedConn = $this->conn;
        } catch (PDOException $exception) {
            error_log('Database connection error: ' . $exception->getMessage());
            die('Error de conexión con la base de datos. Verificá que MySQL esté activo y schema.sql importado.');
        }

        return $this->conn;
    }
}
