<?php
class Order {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($customer_id, $user_id, $product, $amount) {
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (customer_id, user_id, product, amount)
             VALUES (?,?,?,?)"
        );
        return $stmt->execute([$customer_id, $user_id, $product, $amount]);
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT orders.*, customers.name AS customer, users.username
             FROM orders
             JOIN customers ON orders.customer_id = customers.id
             JOIN users ON orders.user_id = users.id"
        );
    }
}
?>