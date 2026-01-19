<?php
class Database {
    private $host = '127.0.0.1';
    private $port = '5432';
    private $dbname = 'php-e-commerce';
    private $username = 'postgres';
    private $password = '19052003';
    private $conn;
    
    public function connect() {
        $this->conn = null;
        
        try {
            $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname}";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}
?>