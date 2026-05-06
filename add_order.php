<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
   
require 'Database.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$db = (new Database())->connect();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['customer_name'];
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];

    try {
        // insert customer
        $stmt = $db->prepare("INSERT INTO customers (name) VALUES (?)");
        $stmt->execute([$name]);

        // insert order
        $stmt = $db->prepare("INSERT INTO orders (customer_name, product, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$name, $product, $quantity]);

        header("Location: dashboard.php");
        exit();

    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>