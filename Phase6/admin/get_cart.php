<?php
session_start();

// Check if the shopping cart session variable exists
if (!isset($_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'] = [];
}

// Return the shopping cart as a JSON response
header('Content-Type: application/json');
echo json_encode($_SESSION['shoppingCart']);
?>