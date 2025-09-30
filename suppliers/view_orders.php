<?php
// view_orders.php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'streetfood';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!-- Stylish Orders Table -->
<div style="font-family: Arial, sans-serif; padding: 20px;">
    <h1 style="text-align: center; color: #333;">Recent Orders</h1><br>

    <table style="width: 100%; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1); background-color: white;">
        <thead style="background-color: #10B981; color: white;">
            <tr>
                <th style="padding: 12px;">Product</th>
                <th style="padding: 12px;">Quantity</th>
                <th style="padding: 12px;">Supplier Name</th>
                <th style="padding: 12px;">Email</th>
                <th style="padding: 12px;">Phone</th>
                <th style="padding: 12px;">Date</th>
                <th style="padding: 12px;">Track</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                        $loc = trim($row['location']);
                        $isLatLng = preg_match('/(-?\d+\.\d+)[,\s]+(-?\d+\.\d+)/', $loc, $matches);
                        $lat = $isLatLng ? $matches[1] : null;
                        $lng = $isLatLng ? $matches[2] : null;
                        $trackUrl = $isLatLng
                            ? "https://www.google.com/maps/search/?api=1&query={$lat},{$lng}"
                            : "https://www.google.com/maps/search/?api=1&query=" . urlencode($loc);
                    ?>
                    <tr style="text-align: center; border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px; font-weight: bold;"><?= htmlspecialchars($row['product_name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phno']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        <td>
                            <a href="<?= $trackUrl ?>" target="_blank" style="color: #007bff; text-decoration: none;">Track</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" style="padding: 20px;">No supplier orders found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $conn->close(); ?>
