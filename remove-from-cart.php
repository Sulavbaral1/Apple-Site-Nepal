<?php
session_start();

// Check if the cart exists and the index to remove is set
if (isset($_SESSION['cart']) && isset($_POST['index'])) {
    $index = $_POST['index'];

    // Remove the item from the cart
    array_splice($_SESSION['cart'], $index, 1);
}

// Redirect back to the cart page
header("Location: view-cart.php");
exit;
?>
