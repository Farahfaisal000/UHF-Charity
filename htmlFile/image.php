<?php
// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the product ID from the URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch image data from the database
$sql = "SELECT image FROM shop WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$stmt->bind_result($imageData);
$stmt->fetch();
$stmt->close();

// Check if image data is found
if ($imageData) {
    header("Content-Type: image/jpeg");
    echo $imageData;
} else {
    // Provide a fallback image or error message
    header("Content-Type: image/jpeg");
    readfile('../imgg/default.jpg');
}

// Close the database connection
$conn->close();
?>

