<?php
require 'config.php';

if (isset($_GET['delete'])) {

$customer_id = $_GET['delete'];

$stmt = $pdo->prepare("DELETE FROM orders WHERE customer_id=?");
$stmt->execute([$customer_id]);

$stmt2 = $pdo->prepare("DELETE FROM customers WHERE customer_id=?");
$stmt2->execute([$customer_id]);


header("Location: landing.php");
exit;
}
?>