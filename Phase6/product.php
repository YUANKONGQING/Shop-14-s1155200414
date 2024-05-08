<?php
require_once 'admin/database.php';
require_once 'admin/init_twig.php';

$twig = require 'admin/init_twig.php';
$db = new Database();
$conn = $db->getConnection();

// Check if 'catid' is set in the GET request
if (isset($_GET['product_name'])) {
    $productName = $_GET['product_name'];

    // Fetch categories from the database
    $stmt = $conn->query('SELECT * FROM categories');
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // Fetch the product details from the database
    $stmt = $conn->prepare('SELECT * FROM products WHERE name = :name');
    $stmt->execute([':name' => $productName]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the product exists
    if ($product) {
        // Render the page using Twig and the fetched product data
        echo $twig->render('productPage.twig', [
            'categories' => $categories,
            'product' => $product
        ]);
    } else {
        // Handle the case where the product does not exist
        echo 'Product not found.';
    }
} else {
    // Redirect to the list of categories or display an error message
    header('Location: index.php');
    exit;
}
?>
