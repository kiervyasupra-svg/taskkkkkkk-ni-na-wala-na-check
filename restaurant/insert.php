<?php 

require 'config.php';

if(isset($_POST['add'])) {

$first_name = $_POST['first_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$item_id = $_POST['item_id'] ?? '';
$quantity = $_POST['quantity'] ?? '';

if(empty($first_name) || empty($last_name) || empty($item_id) || empty($quantity)) {
    echo "All fields are required!";
    exit;
}

$stmt = $pdo->prepare("INSERT INTO customers (first_name,last_name,phone_number) VALUES (?,?,?)");
$stmt->execute([$first_name,$last_name,$phone_number]);

$customer_id = $pdo->lastInsertId();

$stmt2 = $pdo->prepare("INSERT INTO orders (customer_id,item_id,order_date,quantity) VALUES (?,?,NOW(),?)");
$stmt2->execute([$customer_id,$item_id,$quantity]);

echo "Customer and Order Added successfully";

}
?>