<?php
session_start();

// Clear the shopping cart session variable
$_SESSION['shoppingCart'] = [];

// Return a success response
http_response_code(200);
echo "Shopping cart cleared successfully";
?>