<?php
include("db.php");

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

$product = $data["product_name"] ?? null;
$qty = $data["quantity"] ?? null;
$name=$data["name"] ?? null;
$email=$data["email"] ?? null;
$phno=$data["phno"] ?? null;
$location = $data["location"] ?? null;

if (empty($product) || empty($qty) || empty($location) || empty($name) || empty($email) || empty($phno)) {
    echo "All fields are required.";
    exit;
}

$stmt = $conn->prepare("INSERT INTO orders (product_name, quantity, location,name,email,phno) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sissss", $product, $qty, $location,$name,$email,$phno);

if ($stmt->execute()) {
    echo "Order placed successfully!";
} else {
    echo "Failed to place order.";
}

$stmt->close();
$conn->close();
?>
