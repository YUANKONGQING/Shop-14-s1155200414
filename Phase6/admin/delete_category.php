<?php
require 'init_twig.php';
require_once 'database.php';

$catid = $_GET['catid'] ?? null;
$categoryName = '';

if ($catid) {
    $db = new Database();
    $conn = $db->getConnection();

    $stmt = $conn->prepare('SELECT name FROM categories WHERE catid = ?');
    $stmt->execute([$catid]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    $categoryName = $category['name'];
}

$twig = require 'init_twig.php';
echo $twig->render('confirm_delete_category.twig', ['catid' => $catid, 'categoryName' => $categoryName]);
?>
