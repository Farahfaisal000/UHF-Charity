<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = intval($_GET['user_id']);
$sql = "SELECT * FROM users WHERE User_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found";
    exit;
}

$stmt->close();
$conn->close();
?>

<form action="update_user.php" method="post">
    <input type="hidden" name="user_id" value="<?php echo $user['User_id']; ?>">
    <label>Username:</label>
    <input type="text" name="username" value="<?php echo $user['User_name']; ?>"><br>
    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $user['email']; ?>"><br>
    <label>Password:</label>
    <input type="password" name="password" value="<?php echo $user['password']; ?>"><br>
    <label>Country:</label>
    <input type="text" name="country" value="<?php echo $user['country']; ?>"><br>
    <label>City:</label>
    <input type="text" name="city" value="<?php echo $user['city']; ?>"><br>
    <label>Availability:</label>
    <input type="text" name="availability" value="<?php echo $user['availability']; ?>"><br>
    <label>Program ID:</label>
    <input type="text" name="program_id" value="<?php echo $user['program_id']; ?>"><br>
    <input type="submit" value="Update">
</form>
</body>
</html>

