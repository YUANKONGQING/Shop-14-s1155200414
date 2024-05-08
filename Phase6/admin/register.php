<?php
require_once 'database.php';  // Adjust path as needed

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    try {
        $stmt->execute([$username, $password]);
        echo "User registered successfully.";
        // You can redirect or handle post-registration logic here
    } catch (PDOException $e) {
        echo "Registration failed: " . $e->getMessage();
    }
}
?>