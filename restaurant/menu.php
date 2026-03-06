<?php
require 'config.php';

// ADD
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, category, price) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['dish_name'], $_POST['category'], $_POST['price']]);
    header("Location: menu.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM orders WHERE item_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM menuitems WHERE item_id = ?")->execute([$id]);
    header("Location: menu.php");
    exit;
}

// FETCH FOR EDIT
$editMenu = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM menuitems WHERE item_id = ?");
    $stmt->execute([$_GET['edit']]);
    $editMenu = $stmt->fetch();
}

// UPDATE
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE menuitems SET dish_name=?, category=?, price=? WHERE item_id=?");
    $stmt->execute([$_POST['dish_name'], $_POST['category'], $_POST['price'], $_POST['item_id']]);
    header("Location: menu.php");
    exit;
}

// FETCH ALL
$menuItems = $pdo->query("SELECT * FROM menuitems ORDER BY category, dish_name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu Items</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

    <!-- NAV -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">🍽️ Menu Items</h2>
        <div class="d-flex gap-2">
            <a href="customers.php" class="btn btn-primary">👤 Customers</a>
            <a href="orders.php" class="btn btn-warning">📋 Orders</a>
        </div>
    </div>

    <!-- FORM CARD -->
    <div class="card shadow mb-4">
        <div class="card-header <?= $editMenu ? 'bg-warning text-dark' : 'bg-success text-white' ?>">
            <strong><?= $editMenu ? '✏️ Edit Menu Item' : '➕ Add Menu Item' ?></strong>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-2 align-items-end">
                <?php if ($editMenu): ?>
                    <input type="hidden" name="item_id" value="<?= $editMenu['item_id'] ?>">
                <?php endif; ?>
                <div class="col-md-4">
                    <label class="form-label">Dish Name</label>
                    <input type="text" name="dish_name" class="form-control"
                           value="<?= htmlspecialchars($editMenu['dish_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control"
                           value="<?= htmlspecialchars($editMenu['category'] ?? '') ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Price (₱)</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0"
                           value="<?= $editMenu['price'] ?? '' ?>" required>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <?php if ($editMenu): ?>
                        <button class="btn btn-warning flex-fill" name="update">Update</button>
                        <a href="menu.php" class="btn btn-secondary flex-fill">Cancel</a>
                    <?php else: ?>
                        <button class="btn btn-success flex-fill" name="add">Add Item</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <strong>Menu Item List</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-success text-center">
                    <tr>
                        <th>ID</th>
                        <th>Dish Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($menuItems)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">No menu items found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($menuItems as $row): ?>
                        <tr>
                            <td class="text-center"><?= $row['item_id'] ?></td>
                            <td><?= htmlspecialchars($row['dish_name']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td class="text-end">₱<?= number_format($row['price'], 2) ?></td>
                            <td class="text-center">
                                <a href="?edit=<?= $row['item_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?delete=<?= $row['item_id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this item? Related orders will also be removed.')">Delete</a>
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