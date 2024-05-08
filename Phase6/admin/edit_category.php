<?php
require 'init_twig.php';
require_once 'database.php';

$twig = require 'init_twig.php';
$db = new Database();
$conn = $db->getConnection();

// Check if 'catid' is set in the GET request
if (isset($_GET['catid'])) {
    $catid = $_GET['catid'];

    $stmt = $conn->prepare('SELECT * FROM categories WHERE catid = ?');
    $stmt->execute([$catid]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt = $conn->query('SELECT pid, name FROM products WHERE catid = ?');
    $stmt->execute([$catid]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Render the edit page with the category data
    echo $twig->render('edit_category.twig', [
        'category' => $category,
        'products' => $products
    ]);
} else {
    // Redirect to the list of categories or display an error message
    header('Location: list_categories.php');
    exit;
}
?>
