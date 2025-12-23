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
    $email = $_POST['emailAddress'];
    $password = $_POST['password'];


    $sql = "SELECT User_id, email, role, image, city, country, Phone_number FROM users WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['User_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $imageData = $user['image'];
        $imageSrc = 'data:image/jpeg;base64,' . base64_encode($imageData);
        $_SESSION['image'] = $imageSrc;
        $_SESSION['address'] = $user['city'] . ', ' . $user['country'];
        $_SESSION['phone'] = $user['Phone_number'];

        echo "<script>
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('email', '" . $user['email'] . "');
            localStorage.setItem('firstChar', '" . $user['email'][0] . "');
        </script>";

        if ($user['role'] == 'Admin') {
            header("Location: admin.php");
            exit();
        } else {
            header("Location: index.php");
            exit();
        }
    } else {
        echo "<p style='color: red;'>Email or password dose not correct</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../CssFile/LoginStyle.css">
    <link rel="icon" type="image" href="../imgg/sc.png">

</head>
<body>

<div class="background">

    <div class="container">
        <img src="../imgg/LK.png" class="logo">
        <button class="hamburger" id="hamburger">&#9776;</button>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="AboutUs.php">About us</a></li>
            <li><a href="#">Pages</a>
                <div class="dropdown-menu">
                    <ul>
                        <li><a href="shop.php">Charity Shop</a></li>
                        <li> <a href="EVENT.php">Event</a></li>
                        <li><a href="volunteer.php">Volunteers</a></li>
                    </ul>
                </div>
            </li>
            <li>
                <a href="donation.php">Donate</a>
                <div class="dropdown-menu">
                    <ul>
                        <li><a href="donateSchool.php">Education</a></li>
                        <li><a href="#">Health </a></li>
                        <li><a href="#">Environmental </a></li>
                        <li><a href="#">Disaster Relief</a></li>
                    </ul>
                </div>
            </li>
            <li><a href="connectus.php">Connect Us</a></li>
            <li class="login-item">
                <?php
                if (isset($_SESSION['user_id'])) {
                    $email = $_SESSION['email'];
                    $username = extractUsername($email);

                    echo '<div id="userButton" class="login-button1" onclick="toggleUserMenu()">' . htmlspecialchars($username) . '</div>';
                    echo '<div id="userDropdown" class="dropdown-menu1" style="display: none;">
                <a href="profile.php">  Profile</a>  <br> <br>
                
                <a href="logout.php">Logout</a>
              </div>';
                } else {
                    echo '<div><button class="login-button" onclick="location.href=\'login.php\'">Log in</button></div>';
                }
                ?>
                <?php
                function extractUsername($email) {
                    return strstr($email, '@', true);
                }
                ?>
            </li>
        </ul>
    </div>
    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userDropdown');
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        }
        document.addEventListener('click', function(event) {
            const userButton = document.getElementById('userButton');
            const menu = document.getElementById('userDropdown');
            if (!userButton.contains(event.target)) {
                menu.style.display = 'none';
            }
        });
    </script>

<div class="wewe">

    <div class="loginForm">

        <h1>Sign In To Your Account</h1>
        <p class="sub-heading"><span>Don't have an account yet?</span><a href="../htmlFile/creatAcount.html" class="sign-up-link" rel="noopener noreferrer">Sign up now.</a></p>

        <form method="POST" action="login.php">
            <div class="form-group form-group--sign-in">
                <label class="control-label" for="email-address">Your email address or charity username</label>
                <div class="form-control-wrapper">
                    <input type="text" id="email-address" name="emailAddress" placeholder="" class="form-control" required>
                </div>
                <label class="control-label" for="password">PASSWORD</label>
                <div class="form-control-wrapper">
                    <div class="input-container">
                        <input type="password" id="password" name="password" placeholder="" class="form-control" required>
                        <img id="toggle-password" src="../imgg/img_3.png" alt="Icon" class="input-icon">
                    </div>
                </div>
                <a class="forgot-password-link" href="forgot_password.php">Forgot your password?</a>

                <button class="btn btn btn--call-to-action btn--large" id="submit-btn" type="submit"><span class="btn__text">Sign In</span></button>

                <div class="separator-container">
                    <div class="separator-line"></div>
                    <div class="separator-text">OR</div>
                    <div class="separator-line"></div>
                </div>

                <div class="buttons-container">
                    <button type="button" class="btn btn--secondary"><img class="btn--icon--google" src="../imgg/img_1.png" alt="Google">Continue With Google</button>
                </div>
            </div>
        </form>

    </div>
    <div class="rightt">
        <h1> Enjoy the Benefits of Your UHF Account</h1>
        <ul>
            <li> Access all your donation receipts in one place, manage your monthly gifts, fundraise for your favourite charity, and more!</li>
            <li>Do you represent a charity? Create unlimited donation forms, launch campaigns, manage event attendees, access reports, and more.</li>
        </ul>
    </div>
</div>

<div class="footer-container">
    <svg xmlns="http://www.w3.org/2000/svg" class="footer-double-waves footer-double-waves--desktop" aria-hidden="true" viewBox="0 0 1280 288.192">
        <g id="Group_3073" data-name="Group 3073" transform="translate(-4612 -2570.808)">
            <g id="Group_3072" data-name="Group 3072" transform="translate(4612 2059)">
                <path id="wave_10_" data-name="wave (10)" d="M1280,96l-42.667,18.8c-42.667,18.8-128,56.4-213.333,62.626-85.333,6.7-170.667-19.152-256-6.227s-170.667,62.273-256,68.971c-85.333,6.227-170.667-31.372-256-56.4-85.333-25.5-170.667-37.246-213.333-43.944L0,133.6V359.192H1280Z" transform="translate(0 415.808)" fill="#1466a9"></path>
                <g id="Group_3056" data-name="Group 3056" transform="translate(0 -36)">
                    <path id="wave_9_" data-name="wave (9)" d="M1280,108.648l-42.667-9.49c-42.667-9.49-128-28.471-213.333-12.634-85.333,15.6-170.667,66.61-256,72.719-85.333,6.347-170.667-31.615-256-31.615S341.333,165.59,256,184.571,85.333,203.552,42.667,203.552H0v18.981H1280Z" transform="translate(0 576.468)" fill="#0d4878"></path>
                    <g id="Group_3055" data-name="Group 3055">
                        <rect id="Rectangle_1617" data-name="Rectangle 1617" width="1280" height="38" transform="translate(0 798)" fill="#0d4878"></rect>
                    </g>
                </g>
            </g>
        </g>
    </svg>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var togglePasswordIcon = document.getElementById("toggle-password");

        togglePasswordIcon.addEventListener("click", function() {
            var passwordInput = document.getElementById("password");
            var currentType = passwordInput.getAttribute("type");
            var newType = (currentType === "password") ? "text" : "password";
            passwordInput.setAttribute("type", newType);
            var currentSrc = togglePasswordIcon.getAttribute("src");
            var newSrc = (currentSrc === "../imgg/img_2.png") ? "../imgg/img_3.png" : "../imgg/img_2.png";
            togglePasswordIcon.setAttribute("src", newSrc);
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const loginForm = document.querySelector("#loginForm");
        loginForm.addEventListener("submit", function(event) {
            event.preventDefault();
            localStorage.setItem("isLoggedIn", "true");
            location.href = 'index.php';
        });
    });
</script>
<script src="login.js" defer></script>
</body>
</html>