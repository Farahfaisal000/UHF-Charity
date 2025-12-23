<?php
session_start();
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make a donation</title>
    <link rel="stylesheet" href="../CssFile/donation-form.css">
    <link rel="icon" type="image" href="../imgg/sc.png">
    <script src="login.js" defer></script>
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
                    <li><a href="#">Health</a></li>
                    <li><a href="#">Environmental</a></li>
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
<div class="form">
    <img src="../imgg/12.png" alt="form" class="form-img">
    <form id="donationForm" action="donationProcess.php" method="post">
        <label class="form2" for="DonationRange">Donation Range:</label>
        <input class="forminput" type="number" id="DonationRange" name="DonationRange" required>

        <p class="form2">Payment Method:</p>

        <label for="PaymentCridit"><img class="formpay" src="../imgg/business.png"/></label>
        <input class="formiRadio" type="radio" id="PaymentCridit" name="Payment" value="MasterCard" required>

        <label for="PaymentVisa"><img class="formpay" src="../imgg/visa.png" height="512" width="512"/></label>
        <input class="formiRadio" type="radio" id="PaymentVisa" name="Payment" value="Visa" required>

        <label for="PaymentPaypal"><img class="formpay" src="../imgg/paypal.png"/></label>
        <input class="formiRadio" type="radio" id="PaymentPaypal" name="Payment" value="Paypal" required>

        <label class="form2" for="Donoremail">Email:</label>
        <input class="forminput" type="email" id="Donoremail" name="Donoremail" value="<?php echo htmlspecialchars($email); ?>" required>

        <p class="form2">Select a program:</p>
        <label class="firstnamelap"></label>
        <select class="nameinput" name="program" required>
            <?php
            $conn = new mysqli('localhost', 'root', '', 'charity');
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT Pro_id, Pro_name FROM don_pro";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<option value="' . $row['Pro_id'] . '">' . $row['Pro_name'] . '</option>';
                }
            } else {
                echo '<option value="">No programs available</option>';
            }

            $conn->close();
            ?>
        </select>

        <p class="form2">Donate:</p>
        <label class="firstnamelap" for="Paymentone">Donate For One Time</label>
        <input class="formiRadio" type="radio" id="Paymentone" name="dont" value="One Time" required>

        <label class="firstnamelap" for="Paymentmonth">Donate Every Month</label>
        <input class="formiRadio" type="radio" id="Paymentmonth" name="dont" value="Every Month" required>

        <p class="form2">Donor's Address:</p>

        <label class="firstnamelap">Your Country</label>
        <select class="nameinput" name="country" required>
            <option value="Palestine">Palestine</option>
            <option value="Albania">Albania</option>
            <option value="Algeria">Algeria</option>
            <!-- More countries here -->
        </select>

        <label class="firstnamelap" for="Donorcity">Your City</label>
        <input class="nameinput" type="text" id="Donorcity" name="Donorcity" required>

        <input class="resett" type="submit" value="Donate">
        <input class="resett" type="reset" value="Reset">
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const donationForm = document.getElementById("donationForm");
        donationForm.addEventListener("submit", function(event) {
            const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
            if (!isLoggedIn) {
                event.preventDefault();
                alert("Please log in first to donate.");
                location.href = 'login.php';
            } else {
                event.preventDefault(); // Prevent default form submission

                var formData = new FormData(donationForm);

                // Send form data to donationProcess.php using AJAX
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "donationProcess.php", true);

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            var response = xhr.responseText;
                            console.log("Response from server: ", response); // Log response for debugging
                            alert(response); // Show the response in an alert
                            donationForm.reset(); // Reset the form
                        } else {
                            console.error("Error: " + xhr.status);
                        }
                    }
                };

                xhr.send(formData);
            }
        });
    });

    document.getElementById("hamburger").addEventListener("click", function() {
        var menu = document.querySelector(".container ul");
        if (menu.style.display === "block") {
            menu.style.display = "none";
        } else {
            menu.style.display = "block";
        }
    });
</script>

</body>
</html>