<?php

require_once "../config/db.php";

$stmt = $pdo->query("
SELECT
bags.*,
categories.name AS category_name
FROM bags
LEFT JOIN categories
ON categories.id = bags.category_id
");

echo json_encode(
$stmt->fetchAll()
);