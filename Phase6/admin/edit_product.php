<?php
require 'init_twig.php';
require_once 'database.php';

$twig = require 'init_twig.php';
$db = new Database();
$conn = $db->getConnection();

// Check if 'pid' is set in the GET request
if (isset($_GET['pid'])) {
    $pid = $_GET['pid'];

    $stmt = $conn->prepare('SELECT * FROM products WHERE pid = ?');
    $stmt->execute([$pid]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $conn->query('SELECT * FROM categories');
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Render the edit page with the product and categories data
    echo $twig->render('edit_product.twig', ['product' => $product, 'categories' => $categories]);
} else {
    // Redirect to the list of products or display an error message
    header('Location: list_products.php');
    exit;
}
?>
