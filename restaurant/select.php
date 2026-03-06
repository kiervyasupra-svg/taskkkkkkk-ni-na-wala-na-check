<?php
require 'config.php';

$stmt = $pdo->query("
SELECT 
c.customer_id,
c.first_name,
c.last_name,
c.phone_number,
m.dish_name,
m.price,
m.category,
o.quantity,
o.order_id
FROM customers c
INNER JOIN orders o ON c.customer_id = o.customer_id
INNER JOIN menuitems m ON o.item_id = m.item_id
");

$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>