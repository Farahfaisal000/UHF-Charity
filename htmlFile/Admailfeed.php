<?php
session_start(); // Start session to handle success and error messages
require '../vendor/autoload.php'; // Ensure the path is correct

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $toEmail = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));
    $subject = "Message from Charity Platform";
    $fromEmail = 'wafaj2017@gmail.com'; // Your Gmail address

    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'wafaj2017@gmail.com'; // Your Gmail username
        $mail->Password = 'famz zigm bnqf ebmc'; // Your Gmail password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //Recipients
        $mail->setFrom($fromEmail, 'Charity Platform');
        $mail->addAddress($toEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<h1>Message from Charity Platform</h1><p>" . nl2br($message) . "</p>";
        $mail->AltBody = strip_tags($message);

        $mail->send();
        $_SESSION['success'] = "Message sent successfully!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    // Redirect to the same page to clear form data and prevent resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// SQL query to join contact_us with users and fetch required fields
$sql = "SELECT c.contact_id, c.message, c.subject, u.User_name, u.email 
        FROM contact_us c 
        JOIN users u ON c.User_id = u.User_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>United Hope Foundation</title>
    <link rel="icon" type="image" href="../imgg/sc.png" >
    <link rel="stylesheet" href="../CssFile/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .conntainer {
            padding: 20px;
            margin: auto;
            max-width: 1200px;
            margin-top:100px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }

        .message-form {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }

        .message-form input, .message-form textarea, .message-form button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }

        .message {
            margin: 10px 0;
            padding: 10px;
            color: white;
        }

        .message.error {
            background-color: red;
        }

        .message.success {
            background-color: green;
        }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+NSW:wght@100..400&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
    <img src="../imgg/LK.png" class="logo">
    <button class="hamburger" id="hamburger">&#9776;</button>
    <ul>
        <li><a href="Admin.php">Profile</a></li>
        <li><a href="#">Pages</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="AdminShop.php">Charity Shop</a></li>
                    <li><a href="AdminEvent.php">Event</a></li>
                    <li><a href="Adminvol.php">Volunteers</a></li>
                </ul>
            </div>
        </li>

        <li><a href="Admailfeed.php" style="color:#d9ae02">Feedback</a></li>
        <li class="login-item">
            <div>
                <button class="login-button" onclick="location.href='login.php'">Log out</button>
            </div>
        </li>
    </ul>
</div>

<div class="conntainer">

    <h2>Contact Messages</h2>
    <table>
        <thead>
        <tr>
            <th>Contact ID</th>
            <th>User Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>" . htmlspecialchars($row["contact_id"], ENT_QUOTES, 'UTF-8') . "</td>
                    <td>" . htmlspecialchars($row["User_name"], ENT_QUOTES, 'UTF-8') . "</td>
                    <td>" . htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8') . "</td>
                    <td>" . htmlspecialchars($row["subject"], ENT_QUOTES, 'UTF-8') . "</td>
                    <td>" . htmlspecialchars($row["message"], ENT_QUOTES, 'UTF-8') . "</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No results found</td></tr>";
        }
        $conn->close();
        ?>
        </tbody>
    </table>
    <h2 style="margin-top: 100px">Send a Message</h2>
    <?php
    // Display success or error message
    if (isset($_SESSION['success'])) {
        echo '<div class="message success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="message error">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <div class="message-form">
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <input type="email" name="email" placeholder="Recipient's Email" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>

</div>


<footer class="background-footer">
    <div class="footer-sections">
        <!-- Get in touch Section -->
        <ul class="connect-footer1">
            <h1>Get in touch</h1>
            <li>
                <img class="icon-connect" src="../imgg/marker.png" alt="marker">
                <a href="#">Rafedia street, Nablus, Palestine</a>
            </li>
            <li>
                <img class="icon-connect" src="../imgg/phone-plus.png" alt="phone">
                <a href="#">+970 59-2801315</a>
            </li>
            <li>
                <img class="icon-connect" src="../imgg/envelope.png" alt="email">
                <a href="mailto:RTW121@gmail.com">UHF121@gmail.com</a>
            </li>
        </ul>

        <!-- Quick links Section -->
        <ul class="connect-footer">
            <h1>Quick links</h1>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Contact Us</a></li>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms & Conditions</a></li>
        </ul>

        <!-- Gallery Section -->
        <ul class="connect-footer">
            <h1>Gallery</h1>
            <li class="footer-img">
                <img class="gallery" src="../imgg/ph1.jpg" alt="photo1">
                <img class="gallery" src="../imgg/ph2.jpg" alt="photo2">
                <img class="gallery" src="../imgg/ph3.jpg" alt="photo3">
            </li>
            <li class="footer-img">
                <img class="gallery" src="../imgg/ph4.jpg" alt="photo4">
                <img class="gallery" src="../imgg/ph5.jpg" alt="photo5">
                <img class="gallery" src="../imgg/ph6.jpg" alt="photo6">
            </li>
        </ul>

        <!-- Get home Section -->
        <ul class="connnect-footer">
            <h1>New account</h1>
            <li>
                <a>You haven't joined us yet!! Hurry to save a life </a>

            </li>
            <li>

                <div style="position: relative; display: inline-block;">
                    <input class="signFooter" type="text" id="email" name="email" placeholder="your email">
                    <button onclick=" location.href='creatAcount.php'" type="submit"  style="position: absolute; right: 0; top: 0; width:90px;height: 45px ;background-color: #0d4878;font-size: 15px;color: white ">Sign Up</button>
                </div>
            </li>

        </ul>
    </div>

    <!-- Footer Icons Section -->
    <div class="footer-icons">
        <a href="https://www.facebook.com" target="_blank"><img class="ffooter-img" src="../imgg/facebook.png" alt="facebook"></a>
        <a href="https://www.twitter.com" target="_blank"><img class="ffooter-img" src="../imgg/twitter-alt-square.png" alt="twitter"></a>
        <a href="https://www.instagram.com" target="_blank"><img class="ffooter-img" src="../imgg/instagram.png" alt="instagram"></a>
        <a href="https://www.whatsapp.com" target="_blank"><img class="ffooter-img" src="../imgg/whatsapp.png" alt="whatsapp"></a>
        <a href="https://www.linkedin.com" target="_blank"><img class="ffooter-img" src="../imgg/linkedin.png" alt="linkedin"></a>
    </div>
</footer>

</body>
</html>