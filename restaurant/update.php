<?php
require 'config.php';

if(isset($_POST['update'])){

$customer_id = $_POST['customer_id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$phone_number = $_POST['phone_number'];
$item_id = $_POST['item_id'];
$quantity = $_POST['quantity'];

$stmt = $pdo->prepare("UPDATE customers SET first_name=?, last_name=?, phone_number=? WHERE customer_id=?");
$stmt->execute([$first_name,$last_name,$phone_number,$customer_id]);

$stmt2 = $pdo->prepare("UPDATE orders SET item_id=?, quantity=? WHERE customer_id=?");
$stmt2->execute([$item_id,$quantity,$customer_id]);

header("Location: landing.php");
exit;
}
?>