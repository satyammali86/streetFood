<?php
require 'conn.php'; // Make sure $conn is defined here

header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM orders");

$rows = [];

while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);
?>
