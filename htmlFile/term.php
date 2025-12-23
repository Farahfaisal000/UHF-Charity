<?php
session_start();
if (isset($_SESSION['user_id'])) {
    $email = $_SESSION['email'];
    $username = extractUsername($email);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms and Conditions</title>
    <style>
        body {
            font-family: "Comic Sans MS", sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: 	#ecdfec;
            color: white;
            padding: 10px 0;
            text-align: center;
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            display: inline;
            margin-right: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav ul li a:hover {
            text-decoration: underline;
        }

        main {
            padding: 20px;
            max-width: 800px;
            margin: 150px auto;
        }

        .hero {
            text-align: center;
            margin: 20px 0;
        }

        .hero h1 {
            margin-bottom: 10px;
        }

        button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            background-color: 		#bf00ff;
            color: white;
            border-radius: 5px;
        }

        button:hover {
            background-color: 		#bf00ff;
        }

        .content h2 {
            margin-top: 20px;
        }

        footer {
            background-color: #a38f99;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            border-radius: 10px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        h2, h3 {
            margin-top: 0;
        }
        .login-button1 {
            background-color: #d9ae02;
            border: 2px solid #000;
            color: #000;
            font-size: small;
            font-family: "Cascadia Mono";
            text-transform: uppercase;
            padding: 8px 0px;
            top: -6px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
            border-radius: 20px;
            width: 100px;
            right: 20px;
            position: relative;
            text-align: center;

        }
        .login-button1 {
            width: 100px;
            text-align: center;
        }
        .dropdown-menu1 {
            position: static;
            margin: 0;
            background-color: rgba(18, 64, 109, 1);
        }
        .dropdown-menu1 ul li:hover::after {
            content: none;
        }
        .dropdown-menu1 ul li:hover {
            background-color: rgba(255, 255, 255, .2);
        }
        .dropdown-menu1 {
            position: absolute;
            margin: 8px;
            top: 50px;
            left: -10px;
            background-color: rgba(18, 64, 109, 1);
            display: none;
            min-width: 150px;
        }

        .container ul li:hover .dropdown-menu1 {
            display: block;
        }

        .dropdown-menu1 ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dropdown-menu1 ul li {
            padding: 10px;
        }

    </style>
    <link rel="stylesheet" href="../CssFile/style.css">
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
                    <li><a href="../htmlFile/EVENT.php">Event</a></li>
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

<main>
    <section class="hero">
        <h1>Welcome to Our Website</h1>
        <p>Your one-stop solution for all your needs.</p>
        <button id="openModalBtnMain">View Terms and Conditions</button>
    </section>
    <section class="content">
        <h2>About Us</h2>
        <p>We are a leading company in our industry with a passion for providing top-notch services to our customers.</p>
        <h2>Our Services</h2>
        <p>We offer a wide range of services tailored to meet your specific needs. From consulting to implementation, we've got you covered.</p>
    </section>
</main>

<footer>
    <p>&copy; 2025 Our Company. All rights reserved.</p>
</footer>

<div id="termsModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Terms and Conditions</h2>
        <p>Last updated: January 8, 2025</p>
        <p>These terms and conditions outline the rules and regulations for the use of Our Company's Website, located at www.example.com.</p>
        <p>By accessing this website we assume you accept these terms and conditions. Do not continue to use the website if you do not agree to all of the terms and conditions stated on this page.</p>
        <h3>License</h3>
        <p>Unless otherwise stated, Our Company and/or its licensors own the intellectual property rights for all material on the website. All intellectual property rights are reserved. You may access this from the website for your own personal use subjected to restrictions set in these terms and conditions.</p>
        <p>You must not:</p>
        <ul>
            <li>Republish material from the website</li>
            <li>Sell, rent or sub-license material from the website</li>
            <li>Reproduce, duplicate or copy material from the website</li>
            <li>Redistribute content from the website</li>
        </ul>
        <h3>Content Liability</h3>
        <p>We shall not be hold responsible for any content that appears on your Website. You agree to protect and defend us against all claims that is rising on your Website. No link(s) should appear on any Website that may be interpreted as libelous, obscene or criminal, or which infringes, otherwise violates, or advocates the infringement or other violation of, any third party rights.</p>
        <!-- Add more terms as needed -->
    </div>
</div>

<script >
    document.addEventListener('DOMContentLoaded', (event) => {
        const modal = document.getElementById("termsModal");
        const btnMain = document.getElementById("openModalBtnMain");
        const span = document.getElementsByClassName("close")[0];

        const openModal = function() {
            modal.style.display = "block";
        }

        const closeModal = function() {
            modal.style.display = "none";
        }

        btnMain.onclick = openModal;

        span.onclick = closeModal;

        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
    });
</script>
</body>
</html>