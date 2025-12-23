<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_POST['user_id'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$country = $_POST['country'];
$city = $_POST['city'];
$availability = $_POST['availability'];
$program_id = $_POST['program_id'];

$sql = "UPDATE users SET User_name=?, email=?, password=?, country=?, city=?, availability=?, program_id=? WHERE User_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssii", $username, $email, $password, $country, $city, $availability, $program_id, $user_id);

if ($stmt->execute()) {
    echo "User updated successfully!";
} else {
    echo "Error updating user: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
