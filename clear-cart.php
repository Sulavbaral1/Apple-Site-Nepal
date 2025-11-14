<?php
session_start();

// Clear all items from the cart
unset($_SESSION['cart']);

// Redirect back to the cart page
header("Location: view-cart.php");
exit;
?>
