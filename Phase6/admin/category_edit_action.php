<?php
require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['catid'])) {
    $catid = $_POST['catid'];
    $name = $_POST['name'];

    // Update the category in the database
    $stmt = $conn->prepare('UPDATE categories SET name = ? WHERE catid = ?');
    $stmt->execute([$name, $catid]);

    // Redirect to a success page or back to the category list
    header('Location: /admin/success_page.php');
    exit;
} else {
    // Redirect to an error page or display an error message
    header('Location: /admin/error_page.php');
    exit;
}
?>
