<?php
// vendor_location.php
include 'db.php'; // your DB connection file

$sql = "SELECT u.email, l.latitude, l.longitude, l.updated_at
        FROM vendor_location l
        INNER JOIN users u ON l.vendor_id = u.id
        WHERE u.role = 'vendor'
        ORDER BY l.updated_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Locations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: white;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #343a40;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .map-link {
            color: #007bff;
            text-decoration: none;
        }
        .map-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Vendor Location with Email</h2>

<table>
    <tr>
        <th>Vendor Email</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>View Map</th>
        <th>Last Updated</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['latitude']) . "</td>";
            echo "<td>" . htmlspecialchars($row['longitude']) . "</td>";
            echo "<td><a class='map-link' target='_blank' href='https://www.google.com/maps?q={$row['latitude']},{$row['longitude']}'>View Location</a></td>";
            echo "<td>" . htmlspecialchars($row['updated_at']) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No vendor locations found</td></tr>";
    }
    ?>

</table>

</body>
</html>
