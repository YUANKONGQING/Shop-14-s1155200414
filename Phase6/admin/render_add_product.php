<?php
require 'init_twig.php';
require 'database.php';

$twig = require 'init_twig.php';
$db = new Database();
$conn = $db->getConnection();

// Fetch categories from the database
$stmt = $conn->query('SELECT * FROM categories');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Render the add_product.twig template with categories data
echo $twig->render('add_product.twig', ['categories' => $categories]);
?>
