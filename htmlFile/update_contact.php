<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $new_address = $_POST['address'];
    $new_phone = $_POST['phone'];

    // Database connection
    $conn = new mysqli('localhost', 'root', '', 'charity');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "UPDATE users SET city=?, phone_number=? WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssi', $new_address, $new_phone, $user_id);

    if ($stmt->execute()) {
        $_SESSION['address'] = $new_address;
        $_SESSION['phone'] = $new_phone;
        header("Location: Admin.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>