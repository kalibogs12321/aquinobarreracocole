<?php
class Customer {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM customers");
    }

    public function add($name, $email) {
        $stmt = $this->conn->prepare("INSERT INTO customers (name,email) VALUES (?,?)");
        return $stmt->execute([$name,$email]);
    }
}
?>