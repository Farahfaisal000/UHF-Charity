<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Events</title>
    <link rel="icon" type="image" href="../imgg/sc.png" >
    <link rel="stylesheet" href="../CssFile/Event.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+NSW:wght@100..400&display=swap" rel="stylesheet">
</head>
<body>
<div class="background">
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
                        <li><a href="../htmlFile/EVENT.php" style="color:#208541">Event</a></li>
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

    <div id="proparitytext">
        <h1>Join Us in Making a Difference</h1>
        <p>Be a part of our mission to bring positive change to the community.</p>
        <a href="#events" class="regester">Explore Events</a>
    </div>
</div>
<h1 style="text-align: center ;margin-top: 180px ;margin-bottom:5px">Join us and make an impact</h1>
<div class="card-shop" id="events">
    <?php
    // Database connection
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

    // Query to fetch events
    $sql = "SELECT * FROM event";
    $result = $conn->query($sql);

    // Output data of each row
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Convert blob data to base64 format
            $img_src = 'data:image/jpeg;base64,' . base64_encode($row['image']); // Assuming the image format is JPEG

            ?>
            <div class="card">
                <img src="<?php echo $img_src; ?>" alt="<?php echo $row['name']; ?>" >
                <div class="card-content">
                    <h3><?php echo $row['name']; ?></h3>
                    <p><?php echo date_format(date_create($row['date']), 'F j, Y | g:i A'); ?></p>
                    <p><?php echo $row['location']; ?></p>
                    <p><?php echo $row['description']; ?></p>
                    <a href="#" class="button">Learn more</a>
                </div>
            </div>
            <?php
        }
    } else {
        echo "0 results";
    }
    $conn->close();
    ?>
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
                    <input style="height:23px" class="signFooter" type="text" id="email" name="email" placeholder="your email">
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
