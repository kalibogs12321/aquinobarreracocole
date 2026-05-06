<?php
require 'Database.php';

$db = (new Database())->connect();

$id = $_GET['id'];

$stmt = $db->prepare("DELETE FROM customers WHERE id = ?");
$stmt->execute([$id]);

header("Location: reports.php");
exit();
?>