<?php
require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = $_POST['pid'];

    $stmt = $conn->prepare('DELETE FROM products WHERE pid = ?');
    $stmt->execute([$pid]);

    header('Location: /admin/success_page.php');
    exit;
}
?>
