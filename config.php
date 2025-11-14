<?php
$conn = new mysqli("localhost", "root", "", "themac");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
