<?php

namespace App\Utils;

use PDO;

class Database {
    private $host = 'localhost';
    private $dbName = 'ecommerce';
    private $username = 'ecom';
    private $password = '1234';
    private $pdo;
    private $stmt;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    // Prepare and execute a query
    public function query($sql, $params = []) {
        try {
            $this->stmt = $this->pdo->prepare($sql);
            $this->stmt->execute($params);
            return $this->stmt;
        } catch (PDOException $e) {
            die("Query failed: " . $e->getMessage());
        }
    }

    // Fetch a single row
    public function fetch($sql, $params = []) {
        return $this->query($sql, $params)->fetch(PDO::FETCH_ASSOC);
    }

    // Fetch all rows
    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function fetchObj($className, $sql, $params = []){
        return $this->query($sql, $params)->fetchAll(PDO::FETCH_CLASS, $className);
    }
    
    // Fetch a column
    public function fetchColumn($sql, $column, $params = []) {
        return $this->query($sql, $params)->fetchColumn($column);
    }
    
    // Insert and get last inserted ID
    public function insert($sql, $params = []) {
        $this->query($sql, $params);
        return $this->pdo->lastInsertId();
    }
    
    // Update and get last update ID
    public function update($sql, $params = []) {
        $this->query($sql, $params);
        return $this->pdo->lastInsertId();
    }

    // Get the underlying PDO instance if needed
    public function getPDO() {
        return $this->pdo;
    }
}
