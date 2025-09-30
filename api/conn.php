<?php
$conn = new mysqli("localhost", "root", "", "streetfood");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
