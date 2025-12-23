<?php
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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $country = $_POST['country'];
    $city = $_POST['city'];
    $program_id = $_POST['program_id'];
    $availability = $_POST['availability'];

    // Handle image upload
    $image = $_FILES['image']['tmp_name'];
    $imageContent = addslashes(file_get_contents($image));

    $stmt = $conn->prepare("INSERT INTO users (User_name, email, password, country, city, program_id, availability, image, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Volunteer')");
    $stmt->bind_param("ssssssss", $username, $email, $password, $country, $city, $program_id, $availability, $imageContent);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }
    $stmt->close();
    $conn->close();
}
?>