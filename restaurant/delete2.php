<?php
if(isset($_GET['delete']) && is_numeric($_GET['delete'])){
    $id = $_GET['delete'];

    // Delete related orders first
    $stmt = $pdo->prepare("DELETE FROM orders WHERE item_id = ?");
    $stmt->execute([$id]);

    // Now delete the menu item
    $stmt = $pdo->prepare("DELETE FROM menuitems WHERE item_id = ?");
    $stmt->execute([$id]);

    header("Location: menu.php");
    exit();
}
?>