<?php
session_start();
$servername = "localhost";
$dbusername = "root";
$password = "";
$dbname = "charity";

$conn = new mysqli($servername, $dbusername, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function safely_echo($value) {
    return htmlspecialchars($value);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop</title>
    <link rel="stylesheet" href="../CssFile/shopstyle.css">
    <link rel="icon" type="image" href="../imgg/sc.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+AU+NSW:wght@100..400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

    <!-- JS for Swiper -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <style>
        /* Additional styles can be added here */
    </style>
</head>
<body>

<!-- Navigation bar -->
<div class="container">
    <img src="../imgg/LK.png" class="logo">
    <button class="hamburger" id="hamburger">&#9776;</button>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="AboutUs.php">About us</a></li>
        <li>
            <a href="#" style="color:#208541">Pages</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="shop.php" style="color:#208541">Charity Shop</a></li>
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
        <li><a href="connectus.php">Connect Us</a></li>
        <li class="login-item">
            <?php
            // Display user information or login button based on session
            if (isset($_SESSION['user_id'])) {
                $email = $_SESSION['email'];
                $username = strstr($email, '@', true);

                echo '<div id="userButton" class="login-button1" onclick="toggleUserMenu()">' . htmlspecialchars($username) . '</div>';
                echo '<div id="userDropdown" class="dropdown-menu1" style="display: none;">
                <a href="profile.php">Profile</a><br><br>
               
                <a href="logout.php">Logout</a>
              </div>';
            } else {
                echo '<div><button class="login-button" onclick="location.href=\'login.php\'">Log in</button></div>';
            }
            ?>
        </li>
    </ul>
</div>

<!-- Background and headline -->
<div class="background">
    <h1 class="h1shop">Welcome to our Charity Shop!</h1>
</div>

<!-- Why Shop with Us section -->
<div class="backWHy">
    <div class="text-content">
        <h1>Why Shop with Us</h1>
        <p>
            UHF is more than just a retail experience; it's a meaningful way to make a difference. Every purchase you make directly supports our charitable initiatives, helping to fund vital programs that provide food, shelter, education, and healthcare to those in need. Unlike conventional retailers, our profits go straight back into the community, ensuring that your money has a lasting, positive impact. By choosing to shop with us, you’re not only getting high-quality products but also contributing to a brighter future for countless individuals and families. Join us in our mission to change lives, one purchase at a time.
        </p>
    </div>
    <img src="../imgg/6.jpg" class="masked-image" alt="Why Shop with Us">
</div>

<!--show prodact-->
<h1 class="taketour">
    Come take a stroll through our store.
</h1>
<div class="card-shop">
    <?php
    $sql_products = "SELECT product_id, name, Description, price, contact_us, image FROM shop";
    $result_products = $conn->query($sql_products);

    if ($result_products->num_rows > 0) {
        while($row = $result_products->fetch_assoc()) {
            $product_id = safely_echo($row['product_id']);
            $name = safely_echo($row['name']);
            $description = safely_echo($row['Description']);
            $price = safely_echo($row['price']);
            $contact_us = safely_echo($row['contact_us']);

            echo '<div class="card">';
            echo "<img src='image.php?id=$product_id' alt='$name' >";  // Updated to use image.php script
            echo '<div class="card-content">';
            echo "<h3>$name</h3>";
            echo "<p>$description</p>";
            echo "<p>Price: $price$</p>";
            echo "<a href='$contact_us' class='button'>Buy</a>";
            echo "<a href='$contact_us' class='See' target='_blank'>See more</a>";
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo "0 results";
    }
    ?>
</div>
<div class="partner">
    <h1>Discover Products from Our Partners</h1>

<div class="partners-slider">
    <?php
    $sql_partners = "SELECT s.owner, s.name AS shop_name, u.image AS user_image 
                     FROM shop s
                     JOIN users u ON s.user_id = u.User_id";

    $result_partners = $conn->query($sql_partners);

    if ($result_partners->num_rows > 0) {
        $counter = 0;
        $partners_per_slide = 4;

        while ($row = $result_partners->fetch_assoc()) {
            $owner = safely_echo($row['owner']);
            $shop_name = safely_echo($row['shop_name']);
            $user_image = $row['user_image']; // Assuming this is stored as a BLOB in the database

            // Convert BLOB data to base64 for image display
            $image_data = base64_encode($user_image);
            $image_src = "data:image/jpeg;base64,$image_data";

            // افتح الشريحة الجديدة إذا كان العداد الحالي هو صفر أو مضاعف 4
            if ($counter % $partners_per_slide === 0) {
                echo "<div class='partner-slide'>";
            }

            // Output partner details
            echo "<div class='partner-item'>";
            echo "<img src='$image_src' alt='$owner' class='partner-image'>";
            echo "<h3 class='partner-name'>$owner</h3>";
            echo "<p class='shop-name'>$shop_name shop owner</p>";
            echo "</div>"; // Close partner-item div

            // أغلق الشريحة الحالية إذا كان العداد الحالي هو الأخير في المجموعة
            if (($counter + 1) % $partners_per_slide === 0) {
                echo "</div>"; // Close partner-slide div
            }

            $counter++;
        }

        // أغلق الشريحة الأخيرة إذا لم يتم إغلاقها بالفعل
        if ($counter % $partners_per_slide !== 0) {
            echo "</div>";
        }
    } else {
        echo "<p>No partners found.</p>";
    }
    ?>
</div>
    <!-- Navigation buttons -->
    <button class="prev-btn">&lt;</button>
    <button class="next-btn">&gt;</button>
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
    const slides = document.querySelectorAll('.partner-slide');
    let currentSlide = 0;

    function showSlide(slideIndex) {
        slides.forEach((slide, index) => {
            slide.style.display = index === slideIndex ? 'flex' : 'none';
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }

    document.querySelector('.prev-btn').addEventListener('click', prevSlide);
    document.querySelector('.next-btn').addEventListener('click', nextSlide);

    // Initialize the first slide
    showSlide(currentSlide);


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

<?php
$conn->close();
?>
