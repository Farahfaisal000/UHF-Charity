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
    <title>Donation</title>
    <link rel="stylesheet" href="../CssFile/donation.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image" href="../imgg/sc.png" >
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+NSW:wght@100..400&display=swap" rel="stylesheet">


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
            <a href="donation.php" style="color:#208541">Donate</a>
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


<div class="backgrun">
    <h1 class="donationHead">We Need Your <br>Powerful Hands <br>To Change The World</h1>
        <button class="butonDonate " onclick="location.href='donation_form.php'">Donate Now</button>
    <img class="DonationHead "   src="../imgg/kid-holding-pencil_52276-1.jpg" alt="kids photo">
</div>
<div>
    <div class="HowToHelp">
    <h1 class="h1Help">
        How Could You Help
    </h1>
        <div class="howHelp">

            <img class="icon" src="../imgg/event-planner.png" alt="event"/>
            <h3>
        Attend Our Events
    </h3>
    <p>
        Join us at our events to support our cause, connect with our community, and see the impact of your contributions. Your presence makes a difference!
    </p>
            <a href="EVENT.php" class="button"> Attend Now</a>
    </div>
    <div class="howHelp">
        <img  class="icon" src="../imgg/box.png" alt="donation"/>
        <h3>
            Send a Donation
        </h3>
        <p>
            Your generosity fuels our mission. Every donation, no matter the size, makes a direct impact. Help us create positive change today. Together, we can make a difference.
        </p>
        <a href="donation_form.php" class="button"> Let's Donate</a>
    </div>
    <div class="howHelp">
        <img class="icon" src="../imgg/volunteer.png" alt="volunteer"/>
        <h3>
            Become a Volunteer
        </h3>
        <p>
            Join our team and make a difference in your community! Become a volunteer and lend your time and skills to support our cause. Together, we can create a brighter future.


        </p>
        <a href="VolunteerForm.php" class="button"> Join Us</a>
    </div>
</div>
</div>


<h1 class="cases">Our Cases </h1>
<div class="carousel-container">
    <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
    <div class="carousel">
        <div class="carousel-inner">
            <?php
            // Database connection
            $servername = "localhost";
            $username = "root"; // Replace with your database username
            $password = ""; // Replace with your database password
            $dbname = "charity"; // Replace with your database name

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // SQL query to fetch data from don_pro table
            $sql = "SELECT pro_name, Description, raised, goal, img, more FROM don_pro";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    $pro_name = $row["pro_name"];
                    $description = $row["Description"];
                    $raised = $row["raised"];
                    $goal = $row["goal"];
                    $img = $row["img"];
                    $more = $row["more"];

                    // Output HTML for carousel item
                    echo '<div class="custom-block-wrap">';
                    echo '<div class="custom-block">';
                    echo '<div class="image-container">';
                    echo '<img src="data:image/jpeg;base64,'.base64_encode($img).'" class="donate1card" alt="'.$pro_name.'">';
                    echo '<h5 class="image-text">' . $pro_name . '</h5>';
                    echo '</div>';
                    echo '<div class="custom-block-body">';
                    echo '<p>' . $description . '</p>';
                    echo '<div class="progress">';
                    echo '<div class="progress-bar" role="progressbar" style="width: ' . ($raised / $goal * 100) . '%" aria-valuenow="' . $raised . '" aria-valuemin="0" aria-valuemax="' . $goal . '"></div>';
                    echo '</div>';
                    echo '<div>';
                    echo '<p class="raised"><strong>Raised:</strong> $' . $raised . '</p>';
                    echo '<p class="target"><strong>Goal:</strong> $' . $goal . '</p>';
                    echo '</div>';
                    echo '</div>';
                    echo '<a href="donation_form.php" class="donatbutCard">Donate now</a>';
                    echo '<a href="' . $more . '" class="donatSeeCard">See more</a>'; // Link to "more" column in don_pro
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "0 results";
            }
            $conn->close();
            ?>
        </div>
    </div>
    <button class="next" onclick="moveSlide(1)">&#10095;</button>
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
            <li><a href="connectus.php">Contact Us</a></li>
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
<script src="../script/script.js"></script>
<script src="login.js"></script>


</body>
</html>
