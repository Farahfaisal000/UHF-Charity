<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$amount = $_POST['DonationRange'];
$date = date("Y-m-d");
$donation_type = $_POST['dont'];
$payment_method = $_POST['Payment'];
$program_id = $_POST['program'];

$sql = "INSERT INTO donation (user_id, rang, donate_time, Donation_type, payment_method, pro_id) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iisssi", $user_id, $amount, $date, $donation_type, $payment_method, $program_id);

if ($stmt->execute()) {
    $sql = "UPDATE don_pro SET raised = raised + ? WHERE pro_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $amount, $program_id);
    $stmt->execute();

    echo "Donation successful!";
    error_log("Donation successful for user_id: $user_id, amount: $amount, program_id: $program_id");
} else {
    error_log("Error: " . $stmt->error);
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
