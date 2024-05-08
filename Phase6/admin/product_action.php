<?php
require_once 'database.php';
require 'upload.php';

$db = new Database();
$conn = $db->getConnection();

if (isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $catid = $_POST['catid'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $short_description = $_POST['short_description'];
    $long_description = $_POST['long_description'];
    $imageName = handleFileUpload($_FILES['image']);

    if ($imageName) {
        echo "File Upload Succeed: " . htmlspecialchars($imageName);
    } else {
        echo "File Upload Failed";
    }

    $stmt = $conn->prepare('INSERT INTO products (catid, name, price, short_description, long_description, image) VALUES (?, ?, ?, ?, ?, ?)');
    if ($stmt === false) {
        die('Prepare failed: ' . implode(", ", $conn->errorInfo()));
    }

    $result = $stmt->execute([$catid, $name, $price, $short_description, $long_description, $imageName]);
    if ($result === false) {
        die('Execute failed: ' . implode(", ", $stmt->errorInfo()));
    }

//    echo 'Product added successfully!';
    header('Location: /admin/success_page.php');
    exit;
}
?>

