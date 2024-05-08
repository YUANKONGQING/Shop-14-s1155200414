<?php
require 'init_twig.php';
require_once 'database.php';

$pid = $_GET['pid'] ?? null;
$productName = '';

if ($pid) {
    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare('SELECT name FROM products WHERE pid = ?');
    $stmt->execute([$pid]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    $productName = $product['name'];
}

$twig = require 'init_twig.php';
echo $twig->render('confirm_delete_product.twig', ['pid' => $pid, 'productName' => $productName]);
?>
