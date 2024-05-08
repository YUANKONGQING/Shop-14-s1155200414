<?php
require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $catid = $_POST['catid'];

    $stmt = $conn->prepare('DELETE FROM categories WHERE catid = ?');
    $stmt->execute([$catid]);

    header('Location: /admin/success_page.php');
    exit;
}
?>
