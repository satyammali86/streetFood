<?php
// vendor_location.php
include 'db.php';

$vendor_id = 1; // Hardcoded for now. Later use session or login

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // Check if vendor already has a location
    $checkStmt = $conn->prepare("SELECT * FROM vendor_location WHERE vendor_id = ?");
    $checkStmt->bind_param("i", $vendor_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        // Update location
        $updateStmt = $conn->prepare("UPDATE vendor_location SET latitude = ?, longitude = ?, updated_at = NOW() WHERE vendor_id = ?");
        $updateStmt->bind_param("ddi", $latitude, $longitude, $vendor_id);
        $updateStmt->execute();
        $message = "Live location updated successfully!";
    } else {
        // Insert new location
        $insertStmt = $conn->prepare("INSERT INTO vendor_location (vendor_id, latitude, longitude) VALUES (?, ?, ?)");
        $insertStmt->bind_param("idd", $vendor_id, $latitude, $longitude);
        $insertStmt->execute();
        $message = "Live location added successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vendor Live Location Update</title>
</head>
<body>
    <h2>Auto Fetch & Update Your Live Location</h2>

    <?php if (isset($message)) echo "<p style='color: green;'>$message</p>"; ?>

    <form method="POST" action="" id="locationForm">
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <button type="submit">Update My Live Location</button>
    </form>

    <script>
        function fetchLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        document.getElementById("latitude").value = position.coords.latitude;
                        document.getElementById("longitude").value = position.coords.longitude;
                    },
                    (error) => {
                        alert("Error getting location: " + error.message);
                    }
                );
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        }

        // Fetch location when page loads
        window.onload = fetchLocation;
    </script>

    <hr>
    <h3>Your Last Updated Location</h3>
    <?php
    $showStmt = $conn->prepare("SELECT latitude, longitude, updated_at FROM vendor_location WHERE vendor_id = ?");
    $showStmt->bind_param("i", $vendor_id);
    $showStmt->execute();
    $res = $showStmt->get_result();
    if ($row = $res->fetch_assoc()) {
        echo "<p><strong>Latitude:</strong> " . $row['latitude'] . "</p>";
        echo "<p><strong>Longitude:</strong> " . $row['longitude'] . "</p>";
        echo "<p><strong>Updated At:</strong> " . $row['updated_at'] . "</p>";
    } else {
        echo "<p>No location found yet.</p>";
    }
    ?>
</body>
</html>
