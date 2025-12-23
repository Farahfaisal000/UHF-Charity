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

$sql = "SELECT users.User_name, contact_us.message, program.program_name
FROM contact_us
JOIN users ON contact_us.user_id = users.User_id
JOIN program ON users.program_id = program.program_id
WHERE users.role = 'volunteer'";

$result = $conn->query($sql);

$testimonials = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $testimonials[] = $row;
    }
} else {
    echo "No testimonials found.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volunteer</title>
    <link rel="icon" type="image" href="../imgg/sc.png">
    <link rel="stylesheet" href="../CssFile/style.css">
    <link rel="stylesheet" href="../CssFile/volunteer.css">
    <script src="login.js"></script>
</head>
<body>

<div class="container">
    <img src="../imgg/LK.png" class="logo">
    <button class="hamburger" id="hamburger">&#9776;</button>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="AboutUs.php">About us</a></li>
        <li><a href="#" style="color:#208541">Pages</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="shop.php">Charity Shop</a></li>
                    <li> <a href="../htmlFile/EVENT.php">Event</a></li>
                    <li><a href="volunteer.php" style="color:#208541">Volunteers</a></li>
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
<div class="backgroundVol">
    <h1 class="volhead">
        Volunteering
    </h1>
    <p class="paraVolunteer" id="paraaf">
        Join us as a volunteer and be a force for positive change in your community. Volunteering with us offers a unique opportunity to contribute your time and talents to meaningful projects that make a tangible impact. Whether you’re passionate about helping the underprivileged, supporting educational initiatives, or protecting the environment, we have a range of programs where you can get involved. Our volunteers are the heart of our mission, and we provide all the training and resources you need to succeed. Together, we can create a brighter future for everyone. Start your journey today and see how you can make a difference!
        <a href="VolunteerForm.php" target="_blank" class="button" onclick="checkLogin()">Become a Volunteer</a>    </p>
</div>
<script>
    function checkLogin() {
        fetch('check_login.php')
            .then(response => response.json())
            .then(data => {
                if (!data.loggedIn) {
                    alert('You need to log in first.');
                    window.location.href = 'login.php';
                } else {
                    window.location.href = 'VolunteerForm.php';
                }
            });
    }
</script>
<div class="requ" id="paraaf">
    <div class="text-content">
        <h1>PROGRAM REQUIREMENTS</h1>
        <ul>
            <li>Those above 16 y/o can apply for the Volunteering & internship programs.</li>
            <li>To apply for an internship, minimum tenure is 1 month wherein interns work for 6 days a week and 7 hours a day.</li>
            <li>To apply for volunteering, minimum tenure of commitment is three months wherein volunteers work for about 2-4 hours a day.</li>
            <li>You should have an authorized photo ID.</li>
            <li>Willingness to work in an environment having unfavorable living conditions and unhealthy surroundings.</li>
            <li>We will be analyzing your documents for a background check.</li>
        </ul>
        <a href="VolunteerForm.php" class="button" target="_blank">JOIN US!!</a>
    </div>
    <img class="iconn" src="../imgg/ff.jpg" alt="">
</div>

<div class="HowToHelp">
    <h1 class="h1Help">
        Volunteer with Our Progressive Programs
    </h1>
    <div class="howHelp">
        <img class="icon" src="../imgg/planner.png" alt="event"/>
        <h3>Event Planning and Support</h3>
        <p>Help organize and run community events such as festivals, fundraisers, or educational workshops. Volunteers can assist with logistics, marketing, and on-the-day activities.</p>
        <a href="EVENT.php" class="button">See More</a>
    </div>
    <div class="howHelp">
        <img class="icon" src="../imgg/healthcare.png" alt="donation"/>
        <h3>Health and Wellness Workshops</h3>
        <p>Conduct or assist in workshops focusing on health education, fitness, or mental wellness. These can include topics like nutrition, exercise, and stress management.</p>
        <a href="donation_form.php" class="button">See More</a>
    </div>
    <div class="howHelp">
        <img class="icon" src="../imgg/food.png" alt="volunteer"/>
        <h3>Food Bank Assistance</h3>
        <p>Help sort, package, and distribute food at local food banks. This activity ensures that vulnerable populations have access to essential nutrition.</p>
        <a href="#" class="button">See More</a>
    </div>
    <div class="howHelp">
        <img class="icon" src="../imgg/earthquake.png" alt="event"/>
        <h3>Disaster Relief Support</h3>
        <p>Assist in preparing and distributing emergency supplies, setting up shelters, or providing support services during natural disasters. This role is critical in crisis management.</p>
        <a href="#" class="button">See More</a>
    </div>
    <div class="howHelp">
        <img class="icon" src="../imgg/classroom.png" alt="event"/>
        <h3>Literacy and Education Programs</h3>
        <p>Volunteer to teach or assist in literacy programs, helping children and adults improve their reading and writing skills. This can be through one-on-one tutoring or group classes.</p>
        <a href="#" class="button">See More</a>
    </div>
    <div class="howHelp">
        <img class="icon" src="../imgg/coach.png" alt="event"/>
        <h3>School and Youth Sports Coaching</h3>
        <p>Shape Futures: Volunteer as a Coach or Assistant for Youth Sports Teams. Empower teamwork, physical fitness, and discipline among young athletes.</p>
        <a href="#" class="button">See More</a>
    </div>
</div>

<h1 class="volunt">VOLUNTEER AT WORK</h1>
<div class="slider-frame">
    <div class="slide-img">
        <div class="img-cont">
            <img src="../imgg/123.jpg" alt="">
        </div>
        <div class="img-cont">
            <img src="../imgg/121.jpg" alt="">
        </div>
        <div class="img-cont">
            <img src="../imgg/food-bank-shutterstock.avif" alt="">
        </div>
        <div class="img-cont">
            <img src="../imgg/121.jpg" alt="">
        </div>
        <div class="img-cont">
            <img src="../imgg/food-bank-shutterstock.avif" alt="">
        </div>
        <div class="img-cont">
            <img src="../imgg/123.jpg" alt="">
        </div>
    </div>
</div>
<div class="testimonials">
    <h3 class="section-title">What Our Volunteers Say</h3>
    <?php foreach($testimonials as $testimonial): ?>
        <div class="testimonial">
            <p class="testimonial-text">"<?php echo htmlspecialchars($testimonial['message']); ?>"</p>
            <footer class="testimonial-footer">
                <?php echo htmlspecialchars($testimonial['User_name']); ?>,
                <cite class="source-title"><?php echo htmlspecialchars($testimonial['program_name']); ?></cite>
            </footer>
        </div>
    <?php endforeach; ?>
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
            <li><a href="privicy.html">Privacy Policy</a></li>
            <li><a href="term.php">Terms & Conditions</a></li>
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

    document.getElementById('becomeVolunteerBtn').addEventListener('click', function(event) {
        <?php if (!isset($_SESSION['user_id'])): ?>
        alert('You need to log in first. Please log in and then click on "Become a Volunteer" again.');
        event.preventDefault();
        location.href = 'login.php';
        <?php endif; ?>
    });
</script>
</body>
</html>