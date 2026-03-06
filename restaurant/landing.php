<?php
require 'config.php';
require 'update.php';
require 'delete.php';
require 'select.php';

$editOrder = null;

/* ADD ORDER */
if(isset($_POST['add'])){
    
    $stmt = $pdo->prepare("INSERT INTO customers(first_name,last_name,phone_number) VALUES(?,?,?)");
    $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['phone_number']
    ]);

    $customer_id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO orders(customer_id,item_id,quantity) VALUES(?,?,?)");
    $stmt->execute([
        $customer_id,
        $_POST['item_id'],
        $_POST['quantity']
    ]);
}

/* DELETE ORDER */
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id=?");
    $stmt->execute([$_GET['delete']]);
}

/* EDIT ORDER */
if(isset($_GET['edit'])){
    
$stmt = $pdo->prepare("
SELECT c.*,o.item_id,o.quantity
FROM customers c
JOIN orders o ON c.customer_id=o.customer_id
WHERE c.customer_id=?
");

$stmt->execute([$_GET['edit']]);
$editOrder = $stmt->fetch();
}

/* UPDATE ORDER */
if(isset($_POST['update'])){

$stmt = $pdo->prepare("UPDATE customers SET first_name=?,last_name=?,phone_number=? WHERE customer_id=?");
$stmt->execute([
$_POST['first_name'],
$_POST['last_name'],
$_POST['phone_number'],
$_POST['customer_id']
]);

$stmt = $pdo->prepare("UPDATE orders SET item_id=?,quantity=? WHERE customer_id=?");
$stmt->execute([
$_POST['item_id'],
$_POST['quantity'],
$_POST['customer_id']
]);

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Restaurant Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h2 class="text-center">Restaurant Orders</h2>

<a href="menu.php" class="btn btn-success mb-3">Manage Menu</a>

<div class="row">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<?= $editOrder ? "Edit Order" : "Add Order" ?>
</div>

<div class="card-body">

<form method="POST">

<?php if($editOrder): ?>
<input type="hidden" name="customer_id" value="<?= $editOrder['customer_id'] ?>">
<?php endif; ?>

<input type="text" name="first_name" class="form-control mb-2"
placeholder="First Name"
value="<?= $editOrder['first_name'] ?? '' ?>">

<input type="text" name="last_name" class="form-control mb-2"
placeholder="Last Name"
value="<?= $editOrder['last_name'] ?? '' ?>">

<input type="text" name="phone_number" class="form-control mb-2"
placeholder="Phone"
value="<?= $editOrder['phone_number'] ?? '' ?>">

<select name="item_id" class="form-select mb-2">

<?php
$stmt = $pdo->query("SELECT * FROM menuitems");
while($row = $stmt->fetch()):
?>

<option value="<?= $row['item_id'] ?>"
<?= isset($editOrder['item_id']) && $editOrder['item_id']==$row['item_id'] ? "selected":"" ?>>
<?= $row['dish_name'] ?> - ₱<?= $row['price'] ?>
</option>

<?php endwhile; ?>

</select>

<input type="number" name="quantity" class="form-control mb-2"
placeholder="Quantity"
value="<?= $editOrder['quantity'] ?? '' ?>">

<?php if($editOrder): ?>

<button class="btn btn-success w-100" name="update">Update</button>
<a href="landing.php" class="btn btn-secondary w-100 mt-2">Cancel</a>

<?php else: ?>

<button class="btn btn-primary w-100" name="add">Add Order</button>

<?php endif; ?>

</form>

</div>

</div>

</div>

<div class="col-md-8">

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Dish</th>
<th>Category</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

$stmt=$pdo->query("
SELECT c.*,o.quantity,m.dish_name,m.price,m.category
FROM customers c
JOIN orders o ON c.customer_id=o.customer_id
JOIN menuitems m ON o.item_id=m.item_id
");

while($row=$stmt->fetch()):
?>

<tr>

<td><?= $row['customer_id'] ?></td>
<td><?= $row['first_name']." ".$row['last_name'] ?></td>
<td><?= $row['phone_number'] ?></td>
<td><?= $row['dish_name'] ?></td>
<td><?= $row['category'] ?></td>
<td>₱<?= $row['price'] ?></td>
<td><?= $row['quantity'] ?></td>
<td>₱<?= $row['price']*$row['quantity'] ?></td>

<td>

<a href="?edit=<?= $row['customer_id'] ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="?delete=<?= $row['customer_id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this order?')">
Delete
</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>