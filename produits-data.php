<?php
$products = [];

require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
