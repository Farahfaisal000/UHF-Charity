<?php
$email = isset($_GET['email']) ? $_GET['email'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Sent</title>
    <link rel="stylesheet" href="../CssFile/EmailSentStyle.css">
    <style>     body {
            padding: 0;
            margin: 0;
            overflow-x: hidden;
        }


        /* Container styles */
        .container {
            width: 100%;
            margin: auto;
            padding: -20px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: rgba(187, 156, 198, 0.87);
            position: fixed;
            top: 0;
            left: 0;
            z-index:100;
            font-family: "Cascadia Mono";
        }

        .logo {
            width: 80px;
            height: 80px;
            cursor: pointer;
            margin: 0;
            top: 10px;
            position: relative;
            right: -10px;
        }

        .container ul {
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
        }

        .container ul li {
            list-style: none;
            display: inline-block;
            position: relative;
            padding: 15px;
            top: 5px;
            margin-right: 15px;
        }

        .container ul li a {
            text-decoration: none;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }

        .container ul > li::after {
            content: '';
            height: 3px;
            width: 0;
            background: white;
            position: absolute;
            left: 0;
            bottom: 5px;
            transition: width 0.5s;
        }

        .container ul > li:not(.login-item):hover::after {
            width: 100%;
        }

        .dropdown-menu ul li::after,
        .dropdown-menu ul li:hover::after {
            content: none;
        }

        .dropdown-menu ul li:hover {
            background-color: rgba(255, 255, 255, .2);
        }

        .dropdown-menu {
            position: absolute;
            margin: 8px;
            top: 50px;
            left: -10px;
            background-color: rgba(187, 156, 198, 0.87);
            display: none;
            min-width: 150px;
        }

        .container ul li:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dropdown-menu ul li {
            padding: 10px;
        }

        .dropdown-menu ul li a {
            color: white;
            font-family: "Cascadia Mono";
            font-size: 12px;
        }
        .butttonDonate{
            background-color: #A46D82;
            border: none;
            color: white;
            padding: 10px;
            cursor: pointer;
            font-size: 18px;
            margin-left: 40px;
            margin-top: 50px;
            width: 200px;
            border-radius: 6px;
        }
        .butttonDonate:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgb(4, 0, 0);
        }
        .login-button {
            background-color: #A46D82;
            border: 2px solid #000;
            color: #000;
            font-size: small;
            font-family: "Cascadia Mono";
            text-transform: uppercase;
            padding: 8px 16px;
            top: -6px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
            border-radius: 20px;
            width: 100px;
            right: 20px;
            position: relative;
        }

        /* Styles for the hamburger menu button */
        .hamburger {
            display: none;
            font-size: 30px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }

        /* Media Queries for responsiveness */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: flex-start;
                padding: 10px;
            }

            .logo {
                width: 80px;
                height: 80px;
            }

            .container ul {
                display: none; /* Hide the menu initially */
                flex-direction: column;
                width: 100%;
            }

            .container ul li {
                display: block;
                padding: 10px 0;
                margin: 5px 0;
                width: 100%;
                text-align: left;
            }

            .login-button {
                width: 100%;
                text-align: center;
            }

            .dropdown-menu {
                position: static;
                margin: 0;
                background-color: rgba(187, 156, 198, 0.87);
            }

            .dropdown-menu ul {
                display: none;
            }

            .container ul li:hover .dropdown-menu ul {
                display: block;
            }

            .hamburger {
                display: block; /* Show the hamburger menu button */
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }

            .logo {
                width: 60px;
                height: 60px;
            }

            .container ul li a {
                font-size: 12px;
            }

            .login-button {
                padding: 6px 12px;
            }
        }
    </style>
</head>
<body>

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

<div style="text-align: center">
    <div style="text-align: center">
        <h1 style="text-align: center; margin-top: 200px;">Email Sent</h1>
        <p style="font-size: 20px">We sent an email to <strong><?php echo htmlspecialchars($email); ?></strong>! If this email is <br>connected to a UHF account, you'll be able to reset your<br> password.</p>
        <p style="text-align: center; font-size: 20px">Didn't get the email? Try these tips from our <a href="#">Help center</a>.</p>
        <button style="border-radius: 10px;
            width: 80%;
            max-width: 100px;
            height: 40px;
            margin: 10px 20px;
            background-color: #8c2e2e;
            color: white;
            border: none;
            cursor: pointer;" onclick="location.href='forgot_password.php'">Resend Email</button>
        <button style="border-radius: 10px;
            width: 80%;
            max-width: 100px;
            height: 40px;
            margin: 20px 20px;
            background-color: #8c2e2e;
            color: white;
            border: none;
            cursor: pointer;"  onclick="location.href='login.php'">Back to Login</button>
    </div>
</div>
</body>
</html>
