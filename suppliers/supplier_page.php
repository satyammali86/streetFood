<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'streetfood';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vendor Page - Recent Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        button {
            padding: 10px 20px;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            display: none; /* Initially hidden */
        }

        th, td {
            border: 1px solid #888;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #333;
            color: #fff;
        }

        h2 {
            margin-top: 40px;
        }
    </style>
</head>
<body>

<h1>Supplier Dashboard</h1>
<button onclick="document.getElementById('ordersTable').style.display = 'table';">Show Recent Orders</button>

<?php
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table id='ordersTable'>";
    echo "<tr><th>ID</th><th>Product</th><th>Quantity</th><th>Supplier Name</th><th>Email</th><th>Phone</th><th>Date</th><th>Track</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['product_name']."</td>";
        echo "<td>".$row['quantity']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['phno']."</td>";
        echo "<td>".$row['created_at']."</td>";

        $location = trim($row['location']);
        if (preg_match('/(-?\d+\.\d+)[,\s]+(-?\d+\.\d+)/', $location, $matches)) {
            $lat = $matches[1];
            $lng = $matches[2];
            $trackUrl = "https://www.google.com/maps/search/?api=1&query=$lat,$lng";
        } else {
            $trackUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($location);
        }

        echo "<td><a href='$trackUrl' target='_blank'>Track</a></td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>No orders found.</p>";
}
$conn->close();
?>

</body>
</html>
