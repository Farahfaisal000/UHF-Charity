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

// Check if user IDs are set
if (isset($_POST['user_ids'])) {
    $user_ids = json_decode($_POST['user_ids'], true);
    $placeholders = implode(',', array_fill(0, count($user_ids), '?'));
    $types = str_repeat('i', count($user_ids));

    $stmt = $conn->prepare("DELETE FROM users WHERE User_id IN ($placeholders)");
    $stmt->bind_param($types, ...$user_ids);

    if ($stmt->execute()) {
        echo "Users deleted successfully.";
    } else {
        echo "Error deleting users: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}

$conn->close();
?>