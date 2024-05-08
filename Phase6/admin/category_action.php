<?php
require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];

    try {
        $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
        if ($stmt === false) {
            throw new Exception('Prepare failed: ' . implode(", ", $conn->errorInfo()));
        }

        $result = $stmt->execute([$name]);
        if ($result === false) {
            throw new Exception('Execute failed: ' . implode(", ", $stmt->errorInfo()));
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    header('Location: /admin/success_page.php');
    exit;
}
?>
