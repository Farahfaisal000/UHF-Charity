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
    <title>Connect Us</title>
    <link rel="icon" type="image" href="../imgg/sc.png" >
    <link rel="stylesheet" href="../CssFile/contactStyle.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+NSW:wght@100..400&display=swap" rel="stylesheet">
    <script>
        // Function to display alert message
        function showAlertFromUrl() {
            const urlParams = new URLSearchParams(window.location.search);
            const message = urlParams.get('message');
            if (message) {
                alert(decodeURIComponent(message));
            }
        }
    </script>

</head>
<body onload="showAlertFromUrl()">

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
                    <li><a href="EVENT.php">Event</a></li>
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
        <li><a href="connectus.php" style="color:#208541">Connect Us</a></li>
        <li class="login-item">
            <?php
            if (isset($_SESSION['user_id'])) {
                $email = $_SESSION['email'];
                $username = extractUsername($email);

                echo '<div id="userButton" class="login-button1" onclick="toggleUserMenu()">' . htmlspecialchars($username) . '</div>';
                echo '<div id="userDropdown" class="dropdown-menu1" style="display: none;">
                <a href="Admin.php">  Profile</a>  <br> <br>
               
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
<div class="video-container">
    <iframe class="myvideo"
            src="https://www.youtube.com/embed/CiFoHm7HD94?autoplay=1&mute=1&loop=1&playlist=CiFoHm7HD94"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
    </iframe>
</div>

<h1 class="getintouch">Get in touch</h1>

<div class="threeway">
    <div class="oneway">
        <img src="../imgg/phone-plus.png" class="iconn">
        <h5>+970 59-2801315</h5>
    </div>

    <div class="oneway">
        <img src="../imgg/marker.png" class="iconn">
        <h5>Rafedia street, Nablus, Palestine</h5>
    </div>

    <div class="oneway">
        <img src="../imgg/envelope.png" class="iconn">
        <h5>UHF121@gmail.com</h5>
    </div>
</div>

<div class="connect-wrapper">
    <div class="connectForm">
        <p>Connect with us effortlessly, use our contact form below to share your thoughts, inquiries, or feedback. We value your messages and look forward to hearing from you at United Hope Foundation.</p>
        <form action="../phpFile/submit_contact.php" method="POST">
            <div><input type="email" class="email" name="email" placeholder="Your Email" required></div>
            <div><input type="text" class="email" name="subject" placeholder="Subject" required></div>
            <div><textarea class="message" name="message" placeholder="Message" required></textarea></div>
            <div><button type="submit" class="sentMsg">Send Message</button></div>
        </form>
    </div>

    <div class="social">
        <h1>Follow Us</h1>
        <div class="face">
            <img src="../imgg/facebook.png" class="iconn">
            <div class="face-text">
                <p> Facebook</p>
                <a href="https://www.facebook.com/?locale=ar_AR" target="_blank">https://www.facebook.com/?locale=ar_AR</a>
            </div>
        </div>

        <div class="face">
            <img src="../imgg/twitter-alt-square.png" class="iconn">
            <div class="face-text">
                <p> Twitter</p>
                <a href="https://www.facebook.com/?locale=ar_AR" target="_blank">https://www.Twitter.com/?locale=ar_AR</a>
            </div>
        </div>

        <div class="face">
            <img src="../imgg/instagram.png" class="iconn">
            <div class="face-text">
                <p>Instagram</p>
                <a href="https://www.facebook.com/?locale=ar_AR" target="_blank">https://www.Instagram.com/?locale=ar_AR</a>
            </div>
        </div>

        <div class="face">
            <img src="../imgg/linkedin.png" class="iconn">
            <div class="face-text">
                <p style="display: block">LinkedIn</p>
                <a href="https://www.facebook.com/?locale=ar_AR" target="_blank">https://www.linkedIn.com/?locale=ar_AR</a>
            </div>
        </div>
    </div>
</div>

<section class="map">
    <h2 class="getintouch">Our Location</h2>
    <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3379.726332453232!2d35.23713881561065!3d32.23323482154879!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x151c76b7c00e0cd7%3A0x5786dfd6fca51855!2sRafidia%20St%2C%20Nablus!5e0!3m2!1sen!2s!4v1627033949835!5m2!1sen!2s"
            width="600"
            height="300"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
    </iframe>
</section>

<div class="support">
    <div class="howHelp">
        <img class="icon" src="../imgg/vvpng.png" alt="event">
        <h3>Support Center</h3>
        <section class="contact-info">
            <h2>Contact Information</h2>
            <p><strong>Email:</strong> UHFcharity@gmail.com</p>
            <p><strong>Phone:</strong> +1 (123) 456-7890</p>
            <p><strong>Hours:</strong> Monday - Friday, 9 AM - 5 PM</p>
        </section>
        <a href="#" class="buttoon" onclick="window.location.href='Support.php';">Connect Support</a>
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
            <li><a href="AboutUs.php">About Us</a></li>
            <li><a href="connectus.html">Contact Us</a></li>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms & Conditions</a></li>
        </ul>

        <!-- Gallery Section -->
        <ul class="connect-footer">
            <h1>Gallery</h1>
            <li class="footer-img">
                <img class="gallery" src="../imgg/african-american-boy-drinking-water-from-tap-closeup_392895-411315.jpg" alt="photo1">
                <img class="gallery" src="../imgg/close-up-friends-playing-game_23-2149199883.jpg" alt="photo2">
                <img class="gallery" src="../imgg/group-volunteers-with-garbage-bags-cleaning-park_922936-30975.jpg" alt="photo3">
            </li>
            <li class="footer-img">
                <img class="gallery" src="../imgg/77754.jpg" alt="photo4">
                <img class="gallery" src="../imgg/people-doing-community-service-by-collecting-trash_23-2149109093.jpg" alt="photo5">
                <img class="gallery" src="../imgg/2112.jpg" alt="photo6">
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
                    <button onclick=" location.href='creatAcount.php'" type="submit"  style="position: absolute; right: 0; top: 0; width:90px;height: 45px ;background-color: #0d4878;font-size: 15px ;color: white">Sign Up</button>
                </div>
            </li>

        </ul>
    </div>

    <!-- Footer Icons Section -->
    <div class="footer-icons">
        <a href="https://www.facebook.com/profile.php?id=100009778654273" target="_blank"><img class="ffooter-img" src="../imgg/facebook.png" alt="facebook"></a>
        <a href="https://www.twitter.com" target="_blank"><img class="ffooter-img" src="../imgg/twitter-alt-square.png" alt="twitter"></a>
        <a href="https://www.instagram.com" target="_blank"><img class="ffooter-img" src="../imgg/instagram.png" alt="instagram"></a>
        <a href="https://www.whatsapp.com" target="_blank"><img class="ffooter-img" src="../imgg/whatsapp.png" alt="whatsapp"></a>
        <a href="https://www.linkedin.com" target="_blank"><img class="ffooter-img" src="../imgg/linkedin.png" alt="linkedin"></a>
    </div>
</footer>
<script>
    document.getElementById("hamburger").addEventListener("click", function() {
        var menu = document.querySelector(".container ul");
        if (menu.style.display === "block") {
            menu.style.display = "none";
        } else {
            menu.style.display = "block";
        }
    });
</script>
<script src="login.js"></script>
</body>
</html>
