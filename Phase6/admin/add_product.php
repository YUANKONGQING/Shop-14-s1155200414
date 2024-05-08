<?php
require 'init_twig.php';
require_once 'database.php';

$twig = require 'init_twig.php';
$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->query('SELECT * FROM categories');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo $twig->render('add_product.twig', ['categories' => $categories]);
?>
