<?php
session_start();
if (isset($_SESSION['user_id'])) {
    $email = $_SESSION['email'];
    $username = extractUsername($email);
}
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

// Check if required POST data is set
if (!isset($_POST['email']) || !isset($_POST['username']) || !isset($_POST['password'])) {
    echo "Error: Missing required fields.";
    exit;
}

$email = $_POST['email'];
$user_name = $_POST['username'];
$password = $_POST['password'];

// Validate and sanitize input
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$user_name = htmlspecialchars($user_name);
$password = htmlspecialchars($password);

// Function to validate email format
function isValidEmailFormat($email) {
    $allowedDomains = [
        '@gmail.com' => '/^[a-zA-Z0-9._%+-]+@gmail\.com$/',
        '@hotmail.com' => '/^[a-zA-Z0-9._%+-]+@hotmail\.com$/',
        '@stu.najah.edu' => '/^[a-zA-Z0-9._%+-]+@stu\.najah\.edu$/'
    ];

    foreach ($allowedDomains as $domain => $regex) {
        if (preg_match($regex, $email)) {
            return true;
        }
    }
    return false;
}

// Check if email format is valid
if (!isValidEmailFormat($email)) {
    echo "Invalid email format. Please use @gmail.com, @hotmail.com, or @stu.najah.edu.";
    exit;
}

// Check if email exists
$sql = "SELECT email FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Email already exists.";
} else {
    // Hash the password
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user with role and program_id
    $role = "user";
    $program_id = 1;

    $sql = "INSERT INTO users (User_name, email, password, role, program_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $user_name, $email, $password, $role, $program_id);

    if ($stmt->execute()) {
        echo "User registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();
?>
