<?php
require_once 'database.php';
require 'upload.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = $_POST['pid'];
    $catid = $_POST['catid'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $short_description = $_POST['short_description'];
    $long_description = $_POST['long_description'];
    $imageName = isset($_FILES['image']) ? handleFileUpload($_FILES['image']) : null;

    if ($imageName) {
        echo "File Upload Succeed: " . htmlspecialchars($imageName);
    } else {
        echo "File Upload Failed";
    }

    $stmt = $conn->prepare('UPDATE products SET catid = ?, name = ?, price = ?, short_description = ?, long_description = ?, image = COALESCE(?, image) WHERE pid = ?');
    $stmt->execute([$catid, $name, $price, $short_description, $long_description, $imageName, $pid]);

    header('Location: /admin/success_page.php');
    exit;
}
?>
