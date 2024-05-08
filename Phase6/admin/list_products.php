<?php
require 'init_twig.php';
require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->query('SELECT pid, name FROM products');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$twig = require 'init_twig.php';
echo $twig->render('list_products.twig', ['products' => $products]);
?>
