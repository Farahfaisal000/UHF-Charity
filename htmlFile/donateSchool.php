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
    <title>Donate for school</title>
    <link rel="icon" type="image" href="../imgg/sc.png" >
    <link rel="stylesheet" href="../CssFile/style.css">
    <link rel="stylesheet" href="../CssFile/donSchool.css">
    <link rel="stylesheet" href="../CssFile/donation.css">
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
            <a href="donation.php" style="color:#208541" >Donate</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="donateSchool.php" style="color:#208541">Education</a></li>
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
<div class="backSchool">
<div class="slideshow middle">
    <div class="slides">
        <input type="radio" name="r" id="r1" checked>
        <input type="radio" name="r" id="r2">
        <input type="radio" name="r" id="r3">
        <div class="slide s1">
          <img class="img11" src="../imgg/77754.jpg" alt="">
            <div class="gradient-overlay"></div>
            <div class="text-overlay"><h1 class="forEd">Donate for Education!</h1> <br> Your generous contribution provides essential resources, scholarships, and opportunities for students in need, helping them overcome financial barriers. Together, we can empower the next generation, foster academic excellence, and create a brighter future for all students. Support education today and make a lasting impact on the lives of countless young learners.</div>
        </div>
        <div class="slide">
            <img class="img2" src="../imgg/ph3.jpg" alt="">
            <div class="gradient-overlay"></div>
        </div>
        <div class="slide">
            <img class="img3" src="../imgg/sch.jpeg" alt="">
            <div class="gradient-overlay"></div>
        </div>
    </div>
    <div class="navigation">
        <label for="r1" class="bar"></label>
        <label for="r2" class="bar"></label>
        <label for="r3" class="bar"></label>

    </div>

</div>
</div>
<div >
    <h1 class="part">
        BE PART OF THE STORY
    </h1>
    <div class="yourhelp">
        <h2 class="h2donate">
            How Your Donation Help :
        </h2>
        <ul >
            <li class="list">
               <b>Books and Supplies:</b>  Donations can provide essential textbooks, notebooks, and other learning materials.
            </li>
            <li class="list">
                <b>Facility Upgrades:</b> Donations can fund repairs and improvements to school buildings, ensuring a safe and conducive learning environment.
            </li>
            <li class="list">
               <b> Scholarships:</b> Donations can be used to establish scholarships for students from low-income families, helping them to access quality education.
            </li>
            <li class="list">
                <b>Financial Assistance:</b> Funds can support students in need by covering costs like school fees, uniforms, and transportation.
            </li>
        </ul>

    </div>
    <h1 class="part">
        Help Change Their Future
    </h1>
</div>



<div class="carousel-container">
    <button class="prev" onclick="moveSlide(-1)">&#10094;</button>
    <div class="carousel">
        <div class="carousel-inner">
            <div class="custom-block-wrap">
                <div class="custom-block">
                    <div class="image-container">
                        <img src="../imgg/supl.jpg" class="donate1card" alt="hjk">
                        <h5 class="image-text">  School Supplies </h5>
                    </div>
                    <div class="custom-block-body">
                        <p> Provide essential books, uniforms, and stationery to low-income students, enabling focused learning without financial stress.
                        </p>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" data-percentage="25"></div>
                        </div>
                        <div>
                            <p class="raised"><strong>Raised:</strong> $2500</p>
                            <p class="target"><strong>Goal:</strong> $10000</p>
                        </div>
                    </div>
                    <a href="donation_form.php" class="donatbutcCard">Donate now</a>

                </div>
            </div>
            <div class="custom-block-wrap">
                <div class="custom-block">
                    <div class="image-container">
                        <img src="../imgg/School-renovation.jpg" class="donate1card" alt="hjk">
                        <h5 class="image-text">Renovating Schools</h5>
                    </div>
                    <div class="custom-block-body">
                        <p>Fund the construction and renovation of schools in underserved areas, creating safe and conducive learning environments.</p>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" data-percentage="50"></div>
                        </div>
                        <div>
                            <p class="raised"><strong>Raised:</strong> $2500</p>
                            <p class="target"><strong>Goal:</strong> $5000</p>
                        </div>
                    </div>
                    <a href="donation_form.php" class="donatbutcCard">Donate now</a>

                </div>
            </div>
            <div class="custom-block-wrap">
                <div class="custom-block">
                    <div class="image-container">
                        <img src="../imgg/teacher-courses.jpg" class="donate1card" alt="hjk">
                        <h5 class="image-text">Teacher Training</h5>
                    </div>
                    <div class="custom-block-body">
                        <p>
                            Invest in professional development for teachers, equipping them with modern teaching techniques and resources to enhance student learning.
                        </p>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100" data-percentage="85"></div>
                        </div>
                        <div>
                            <p class="raised"><strong>Raised:</strong> $9500</p>
                            <p class="target"><strong>Goal:</strong> $12,000</p>
                        </div>
                    </div>
                    <a href="donation_form.php" class="donatbutcCard">Donate now</a>

                </div>
            </div>
            <!-- Add more cards as needed -->
            <div class="custom-block-wrap">
                <div class="custom-block">
                    <div class="image-container">
                        <img src="../imgg/tecno.jpg" class="donate1card" alt="hjk">
                        <h5 class="image-text">Technology</h5>
                    </div>
                    <div class="custom-block-body">
                        <p> Support initiatives that provide students with access to computers, internet, and educational software, bridging the digital divide.
                        </p>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" data-percentage="50"></div>
                        </div>
                        <div>
                            <p class="raised"><strong>Raised:</strong> $18,500</p>
                            <p class="target"><strong>Goal:</strong> $32,000</p>
                        </div>
                    </div>
                    <a href="donation_form.php" class="donatbutcCard">Donate now</a>

                </div>
            </div>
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