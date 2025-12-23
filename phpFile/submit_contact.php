<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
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

// Initialize message variable
$messageAlert = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form input values
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Validate input
    if (!empty($email) && !empty($subject) && !empty($message)) {
        // Sanitize input
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $subject = filter_var($subject, FILTER_SANITIZE_SPECIAL_CHARS);
        $message = filter_var($message, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        // Check if email is valid
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Prepare SQL to get user_id based on email
            $sql = "SELECT User_id FROM users WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $user_id = $row['User_id'];

                // Insert the contact message into the contact_us table
                $sql = "INSERT INTO contact_us (user_id, subject, message) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iss", $user_id, $subject, $message);

                if ($stmt->execute()) {
                    $messageAlert = "Message sent successfully!";
                } else {
                    $messageAlert = "Error: " . $stmt->error;
                }
            } else {
                $messageAlert = "No user found with this email.";
            }
        } else {
            $messageAlert = "Invalid email format.";
        }
    } else {
        $messageAlert = "All fields are required.";
    }

    $stmt->close();
}

$conn->close();

// Send the alert message back to the client
echo "<script>
    window.location.href = '../htmlFile/connectus.php?message=' + encodeURIComponent('$messageAlert');
</script>";
?>

