<?php
require 'config.php';

// ADD
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['phone_number']]);
    header("Location: customers.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM orders WHERE customer_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM customers WHERE customer_id = ?")->execute([$id]);
    header("Location: customers.php");
    exit;
}

// FETCH FOR EDIT
$editCustomer = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editCustomer = $stmt->fetch();
}

// UPDATE
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE customers SET first_name=?, last_name=?, phone_number=? WHERE customer_id=?");
    $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['phone_number'], $_POST['customer_id']]);
    header("Location: customers.php");
    exit;
}

// FETCH ALL
$customers = $pdo->query("SELECT * FROM customers ORDER BY customer_id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

    <!-- NAV -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">👤 Customers</h2>
        <div class="d-flex gap-2">
            <a href="orders.php" class="btn btn-warning">📋 Orders</a>
            <a href="menu.php" class="btn btn-success">🍽️ Menu Items</a>
        </div>
    </div>

    <!-- FORM CARD -->
    <div class="card shadow mb-4">
        <div class="card-header <?= $editCustomer ? 'bg-warning text-dark' : 'bg-primary text-white' ?>">
            <strong><?= $editCustomer ? '✏️ Edit Customer' : '➕ Add Customer' ?></strong>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-2 align-items-end">
                <?php if ($editCustomer): ?>
                    <input type="hidden" name="customer_id" value="<?= $editCustomer['customer_id'] ?>">
                <?php endif; ?>
                <div class="col-md-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control"
                           value="<?= htmlspecialchars($editCustomer['first_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control"
                           value="<?= htmlspecialchars($editCustomer['last_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone_number" class="form-control"
                           value="<?= htmlspecialchars($editCustomer['phone_number'] ?? '') ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <?php if ($editCustomer): ?>
                        <button class="btn btn-warning flex-fill" name="update">Update</button>
                        <a href="customers.php" class="btn btn-secondary flex-fill">Cancel</a>
                    <?php else: ?>
                        <button class="btn btn-primary flex-fill" name="add">Add Customer</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <strong>Customer List</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Phone Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No customers found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $row): ?>
                        <tr>
                            <td class="text-center"><?= $row['customer_id'] ?></td>
                            <td><?= htmlspecialchars($row['first_name']) ?></td>
                            <td><?= htmlspecialchars($row['last_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone_number']) ?></td>
                            <td class="text-center">
                                <a href="?edit=<?= $row['customer_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?delete=<?= $row['customer_id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this customer and all their orders?')">Delete</a>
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