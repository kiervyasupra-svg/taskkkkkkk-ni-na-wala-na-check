<?php
require 'config.php';

// ADD
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO orders (customer_id, item_id, quantity, order_date) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$_POST['customer_id'], $_POST['item_id'], $_POST['quantity']]);
    header("Location: orders.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM orders WHERE order_id = ?")->execute([$_GET['delete']]);
    header("Location: orders.php");
    exit;
}

// FETCH FOR EDIT
$editOrder = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editOrder = $stmt->fetch();
}

// UPDATE
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE orders SET customer_id=?, item_id=?, quantity=? WHERE order_id=?");
    $stmt->execute([$_POST['customer_id'], $_POST['item_id'], $_POST['quantity'], $_POST['order_id']]);
    header("Location: orders.php");
    exit;
}

// FETCH ALL ORDERS
$orders = $pdo->query("
    SELECT o.order_id, o.quantity, o.order_date,
           c.customer_id, c.first_name, c.last_name, c.phone_number,
           m.item_id, m.dish_name, m.price, m.category,
           (o.quantity * m.price) AS total
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    JOIN menuitems m ON o.item_id = m.item_id
    ORDER BY o.order_id DESC
")->fetchAll();

// Dropdowns
$customers = $pdo->query("SELECT * FROM customers ORDER BY last_name")->fetchAll();
$menuItems = $pdo->query("SELECT * FROM menuitems ORDER BY dish_name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

    <!-- NAV -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📋 Orders</h2>
        <div class="d-flex gap-2">
            <a href="customers.php" class="btn btn-primary">👤 Customers</a>
            <a href="menu.php" class="btn btn-success">🍽️ Menu Items</a>
        </div>
    </div>

    <!-- FORM CARD -->
    <div class="card shadow mb-4">
        <div class="card-header <?= $editOrder ? 'bg-warning text-dark' : 'bg-warning text-dark' ?>">
            <strong><?= $editOrder ? '✏️ Edit Order' : '➕ Add Order' ?></strong>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-2 align-items-end">
                <?php if ($editOrder): ?>
                    <input type="hidden" name="order_id" value="<?= $editOrder['order_id'] ?>">
                <?php endif; ?>
                <div class="col-md-3">
                    <label class="form-label">Customer</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">-- Select Customer --</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['customer_id'] ?>"
                                <?= isset($editOrder['customer_id']) && $editOrder['customer_id'] == $c['customer_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Menu Item</label>
                    <select name="item_id" class="form-select" required>
                        <option value="">-- Select Item --</option>
                        <?php foreach ($menuItems as $m): ?>
                            <option value="<?= $m['item_id'] ?>"
                                <?= isset($editOrder['item_id']) && $editOrder['item_id'] == $m['item_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['dish_name']) ?> — ₱<?= number_format($m['price'], 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" min="1"
                           value="<?= $editOrder['quantity'] ?? '' ?>" required>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <?php if ($editOrder): ?>
                        <button class="btn btn-warning flex-fill" name="update">Update</button>
                        <a href="orders.php" class="btn btn-secondary flex-fill">Cancel</a>
                    <?php else: ?>
                        <button class="btn btn-warning flex-fill" name="add">Add Order</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <strong>Order List</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-warning text-center">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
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
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-3">No orders found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $row): ?>
                        <tr>
                            <td class="text-center"><?= $row['order_id'] ?></td>
                            <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone_number']) ?></td>
                            <td><?= htmlspecialchars($row['dish_name']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td class="text-end">₱<?= number_format($row['price'], 2) ?></td>
                            <td class="text-center"><?= $row['quantity'] ?></td>
                            <td class="text-end">₱<?= number_format($row['total'], 2) ?></td>
                            <td class="text-center">
                                <a href="?edit=<?= $row['order_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?delete=<?= $row['order_id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this order?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>