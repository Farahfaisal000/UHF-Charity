<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.html");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your password
$dbname = "charity"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details from session
$email = $_SESSION['email'];
$image = $_SESSION['image'];
$address = $_SESSION['address'];
$phone = $_SESSION['phone'];

// Fetch the number of registered volunteers
$sql_volunteers = "SELECT COUNT(*) AS volunteer_count FROM users WHERE role = 'Volunteer'";
$result_volunteers = $conn->query($sql_volunteers);

$volunteer_count = 0;
if ($result_volunteers->num_rows > 0) {
    $row = $result_volunteers->fetch_assoc();
    $volunteer_count = $row['volunteer_count'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>United Hope Foundation</title>
    <link rel="icon" type="image" href="../imgg/sc.png" >
    <link rel="stylesheet" href="../CssFile/style.css">
    <link rel="stylesheet" href="../CssFile/Admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+NSW:wght@100..400&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
    <img src="../imgg/LK.png" class="logo">
    <button class="hamburger" id="hamburger">&#9776;</button>
    <ul>
        <li><a href="Admin.php" style="color:#d9ae02">Profile</a></li>
        <li><a href="#">Pages</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="AdminShop.php">Charity Shop</a></li>
                    <li><a href="AdminEvent.php">Event</a></li>
                    <li><a href="Adminvol.php">Volunteers</a></li>
                </ul>
            </div>
        </li>
        <li><a href="Admailfeed.php">Feedback</a></li>
        <li class="login-item">
            <div>
                <button class="login-button" onclick="location.href='index.php'">Log out</button>
            </div>
        </li>
    </ul>
</div>

<div class="backgrun">
    <img class="donationImage" src="<?php echo $image; ?>" alt="User Image">
    <address class="contactDetails">
        <p class="contactItem"><strong>Address:</strong> <span id="address"><?php echo $address; ?></span></p>
        <p class="contactItem"><strong>Email:</strong> <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></p>
        <p class="contactItem"><strong>Phone:</strong> <span id="phone"><?php echo $phone; ?></span></p>
    </address>
    <button class="buttonDonate" id="editButton">Edit my contact data</button>
</div>

<div id="editForm" style="display:none;">
    <h2>Edit Contact Information</h2>
    <form method="post" action="update_contact.php">
        <label for="address">Address:</label>
        <input type="text" id="addressInput" name="address" value="<?php echo $address; ?>"><br><br>
        <label for="phone">Phone:</label>
        <input type="text" id="phoneInput" name="phone" value="<?php echo $phone; ?>"><br><br>
        <input type="submit" value="Update">
        <button type="button" id="cancelButton">Cancel</button>
    </form>
</div>

<h1 class="st">Statistics</h1>
<div class="section stats">
    <div>
        <h3>Total Donations</h3>
        <p>$25,000</p>
    </div>
    <div>
        <h3>Active Campaigns</h3>
        <p>12</p>
    </div>
    <div>
        <h3>Registered Volunteers</h3>
        <p><?php echo $volunteer_count; ?></p>
    </div>
</div>

<div class="section recent-activities">
    <div>
        <h3>Recent Donations</h3>
        <ul class="ul">
            <li>John Doe - $500</li>
            <li>Jane Smith - $300</li>
            <li>Michael Johnson - $200</li>
        </ul>
    </div>
    <div>
        <h3>Upcoming Events</h3>
        <ul class="ul">
            <li>Charity Run - June 20</li>
            <li>Food Drive - July 10</li>
            <li>Fundraising Gala - August 15</li>
        </ul>
    </div>
</div>

<script>
    document.getElementById("hamburger").addEventListener("click", function() {
        var menu = document.querySelector(".container ul");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    });

    document.getElementById("editButton").addEventListener("click", function() {
        document.getElementById("editForm").style.display = "block";
    });

    document.getElementById("cancelButton").addEventListener("click", function() {
        document.getElementById("editForm").style.display = "none";
    });
</script>
</body>
</html>
