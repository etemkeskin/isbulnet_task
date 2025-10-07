<?php

namespace App\Config;

class Database
{
    private $db_host = 'isbulnet_mysql';
    private $db_username = 'isbulnet_user';
    private $db_password = 'isbulnet_password';
    private $db_name = 'isbulnet';
    private $db_charset = 'utf8mb4';

    private $pdo;
    private static $instance = null;

    public function __construct()
    {
        $this->connect();
    }

    /**
     * Singleton pattern to ensure only one database connection
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Establish PDO connection with proper error handling
     */
    private function connect()
    {
        $dsn = "mysql:host={$this->db_host};dbname={$this->db_name};charset={$this->db_charset}";
        
        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
            \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->db_charset}"
        ];

        try {
            $this->pdo = new \PDO($dsn, $this->db_username, $this->db_password, $options);
        } catch (\PDOException $e) {
            $this->handleConnectionError($e);
        }
    }

    /**
     * Handle database connection errors
     */
    private function handleConnectionError(\PDOException $e)
    {
        $response = [
            'status' => 500,
            'success' => false,
            'data' => [],
            'errors' => ['Database connection failed: ' . $e->getMessage().$this->db_password]
        ];
        
        // Log the error (in production, use proper logging)
        error_log("Database connection error: " . $e->getMessage());
        
        echo json_encode($response);
        die();
    }

    /**
     * Get PDO instance
     */
    public function getPdo()
    {
        return $this->pdo;
    }

    /**
     * Execute a prepared statement with parameters
     */
    public function execute($sql, $params = [])
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (\PDOException $e) {
            $this->handleQueryError($e, $sql, $params);
            return false;
        }
    }

    /**
     * Fetch all rows from a query
     */
    public function fetchAll($sql, $params = [])
    {
        $stmt = $this->execute($sql, $params);
        return $stmt ? $stmt->fetchAll() : [];
    }

    /**
     * Fetch a single row from a query
     */
    public function fetchOne($sql, $params = [])
    {
        $stmt = $this->execute($sql, $params);
        return $stmt ? $stmt->fetch() : false;
    }

    /**
     * Get the last inserted ID
     */
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Begin a transaction
     */
    public function beginTransaction()
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit a transaction
     */
    public function commit()
    {
        return $this->pdo->commit();
    }

    /**
     * Rollback a transaction
     */
    public function rollback()
    {
        return $this->pdo->rollback();
    }

    /**
     * Handle query execution errors
     */
    private function handleQueryError(\PDOException $e, $sql, $params)
    {
        $response = [
            'status' => 500,
            'success' => false,
            'data' => [],
            'errors' => ['Query execution failed: ' . $e->getMessage()]
        ];
        
        // Log the error with query details (in production, use proper logging)
        error_log("Query error: " . $e->getMessage() . " | SQL: " . $sql . " | Params: " . json_encode($params));
        
        echo json_encode($response);
        die();
    }
}