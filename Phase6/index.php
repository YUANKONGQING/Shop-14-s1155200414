<?php
require_once 'admin/database.php';
require_once 'admin/init_twig.php';

// Assuming 'init_twig.php' returns the Twig environment object
$twig = require 'admin/init_twig.php';

// Assuming 'Database' class provides a method to get the PDO connection
$db = new Database();
$conn = $db->getConnection();

// Fetch categories from the database
$stmt = $conn->query('SELECT * FROM categories');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch products with their category names from the database
$stmt = $conn->query('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.catid = c.catid');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Render the page using Twig and the fetched data
echo $twig->render('mainPage.twig', [
    'categories' => $categories,
    'products' => $products
]);
?>
