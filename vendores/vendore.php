<!DOCTYPE html>
<html>
<head>
    <title>Place Order</title>
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 15% auto;
            padding: 20px;
            width: 300px;
            border-radius: 10px;
        }
        .close {
            float: right;
            cursor: pointer;
            font-size: 20px;
        }
    </style>
</head>
<body>

<h2>Place Your Order</h2>
<form id="orderForm">
    <label>Product Name:</label>
    <input type="text" name="product_name" required><br><br>

    <label>Quantity:</label>
    <input type="number" name="quantity" required><br><br>

    <button type="submit">Place Order</button>
</form>

<!-- Location Modal -->
<div id="locationModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>

        <form id="locationForm" onsubmit="submitOrder(event)">
            <input type="text" id="name" name="name" placeholder="Enter Name" required><br>
            <input type="email" id="email" name="email" placeholder="Enter Email" required><br>
            <input type="text" id="phno" name="phno" placeholder="Enter Phone No" required><br>

            <h3>Enter Your Location</h3>
            <button type="button" onclick="getLocation()">Use My Live Location</button><br><br>

            <label>Or enter manually:</label><br>
            <input type="text" id="manualLocation" placeholder="Enter your location"><br><br>

            <button type="submit">Submit Order</button>
        </form>
    </div>
</div>

<script>
let orderData = {};

document.getElementById("orderForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    orderData.product_name = formData.get("product_name");
    orderData.quantity = formData.get("quantity");

    // Show location modal
    document.getElementById("locationModal").style.display = "block";
});

function closeModal() {
    document.getElementById("locationModal").style.display = "none";
}

function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            orderData.location = `${lat},${lon}`;
            alert("Live Location fetched!");
        }, function(error) {
            alert("Error fetching location: " + error.message);
        });
    } else {
        alert("Geolocation is not supported by this browser.");
    }
}

function submitOrder(e) {
    e.preventDefault();

    orderData.name = document.getElementById("name").value;
    orderData.email = document.getElementById("email").value;
    orderData.phno = document.getElementById("phno").value;

    // If live location is not used, take manual
    if (!orderData.location) {
        const manual = document.getElementById("manualLocation").value;
        if (!manual) {
            alert("Please enter your location manually or use live location.");
            return;
        }
        orderData.location = manual;
    }

    fetch("place_order.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(orderData)
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        closeModal();
        document.getElementById("orderForm").reset();
        orderData = {}; // Reset for next use
    })
    .catch(err => alert("Error placing order: " + err));
}
</script>
</body>
</html>
