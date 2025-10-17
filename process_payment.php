<?php
// Database connection
$host = "localhost";
$user = "root"; // default XAMPP user
$pass = "";
$dbname = "boutique_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['customerName'];
$phone = $_POST['customerPhone'];
$address = $_POST['customerAddress'];
$productName = $_POST['productName'];
$amount = $_POST['productAmount'];

// Insert order details
$sql = "INSERT INTO orders (customer_name, phone, address, product_name, amount)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssd", $name, $phone, $address, $productName, $amount);

if ($stmt->execute()) {
    // Generate UPI payment link dynamically
    $upi_id = "es95684@oksbi"; // your UPI ID
    $upi_name = urlencode($name);
    $upi_note = urlencode("$productName | $address");
    $upi_link = "upi://pay?pa=$upi_id&pn=$upi_name&am=$amount&cu=INR&tn=$upi_note";

    // Redirect user to the UPI app
    header("Location: $upi_link");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
