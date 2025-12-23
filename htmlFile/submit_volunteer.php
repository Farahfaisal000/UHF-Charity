<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$volunteer_name = isset($_POST['Donorfirst']) ? trim($_POST['Donorfirst']) : '';
$email = isset($_POST['Donoremail']) ? trim($_POST['Donoremail']) : '';
$phone_number = isset($_POST['Donorlast']) ? trim($_POST['Donorlast']) : '';
$city = isset($_POST['Donorcity']) ? trim($_POST['Donorcity']) : '';
$country = isset($_POST['hf']) ? trim($_POST['hf']) : '';
$availability = isset($_POST['availability']) ? trim($_POST['availability']) : '';
$program = isset($_POST['ProgramEvent']) ? intval($_POST['ProgramEvent']) : 0;

if (!empty($email) && !empty($phone_number) && !empty($program)) {
    $checkEmailSql = "SELECT user_id FROM users WHERE email = ?";
    $stmt = $conn->prepare($checkEmailSql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_id = $row['user_id'];

        $updateUserSql = "UPDATE users SET phone_number = ?, city = ?, country = ?, role='Asked to be Volunteer' WHERE user_id = ?";
        $stmtUpdateUser = $conn->prepare($updateUserSql);
        $stmtUpdateUser->bind_param("sssi", $phone_number, $city, $country, $user_id);
        if ($stmtUpdateUser->execute()) {
            $response["status"] = "success";
            $response["message"] = "User data updated successfully.";
        } else {
            $response["message"] = "Error updating user data: " . $stmtUpdateUser->error;
        }
        $stmtUpdateUser->close();
    } else {
        $sqlInsertUser = "INSERT INTO users (email, phone_number, city, country) VALUES (?, ?, ?, ?)";
        $stmtInsertUser = $conn->prepare($sqlInsertUser);
        $stmtInsertUser->bind_param("ssss", $email, $phone_number, $city, $country);
        if ($stmtInsertUser->execute()) {
            $user_id = $conn->insert_id;
            echo "User registration successful.";
        } else {
            echo "Error in user registration: " . $stmtInsertUser->error;
        }
        $stmtInsertUser->close();
    }

    $sqlVolunteer = "INSERT INTO event_volun (user_id, event_id) VALUES (?, ?)";
    $stmtVolunteer = $conn->prepare($sqlVolunteer);
    $stmtVolunteer->bind_param("ii", $user_id, $program);

    if ($stmtVolunteer->execute()) {
        echo "Volunteer registration successful.";
    } else {
        echo "Error in volunteer registration: " . $stmtVolunteer->error;
    }

    $stmtVolunteer->close();
} else {
    echo "Please fill in all required fields.";
}

$conn->close();
?>