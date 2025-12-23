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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $newPassword = password_hash($_POST['newPassword'], PASSWORD_DEFAULT);

    // Check token in database
    $sql = "SELECT email FROM users WHERE reset_token = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $email = $user['email'];

        // Update password in database
        $sql = "UPDATE users SET password = ?, reset_token = NULL WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $newPassword, $email);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            header("Location: password_reset_success.php");
            exit();
        } else {
            $error = "Password update failed.";
        }
    } else {
        $error = "Invalid or expired token.";
    }
    $stmt->close();
    $conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="../CssFile/ResetPasswordStyle.css">
</head>
<body>
<div class="background">
    <div class="container">
        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php else: ?>
            <p>Password reset successfully! You can now <a href="login.php">log in</a> with your new password.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
