<?php
session_start();

// Get the product details from the AJAX request
$productName = $_POST['productName'];
$productPrice = $_POST['productPrice'];
$productQuantity = $_POST['productQuantity'];

// Check if the shopping cart session variable exists
if (!isset($_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'] = [];
}

// Check if the product is already in the shopping cart
if (array_key_exists($productName, $_SESSION['shoppingCart'])) {
    $_SESSION['shoppingCart'][$productName]['quantity'] += $productQuantity;
    $_SESSION['shoppingCart'][$productName]['price'] += $productPrice;
} else {
    // If the product is not in the shopping cart, add it with the given quantity and price
    $_SESSION['shoppingCart'][$productName] = [
        'quantity' => $productQuantity,
        'price' => $productPrice
    ];
}

// Return a success response
http_response_code(200);
echo "Product added to cart successfully";
?>