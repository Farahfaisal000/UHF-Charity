
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us</title>
    <link rel="stylesheet" href="../CssFile/aboutUsStyle.css">
    <link rel="icon" type="image" href="../imgg/sc.png" >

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
            <li><a href="AboutUs.php" style="color:#208541" >About us</a></li>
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

            </li>
        </ul>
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
    </div>
    <div id="proparitytext">
        <h1 >About Us</h1>
        <p id="para">UHF destination for donating and fundraising online,is a nonprofit that supports other nonprofits by connecting them to donors and companies.</p>
    </div>

    <div id="whyrtw">
        <h1 > Why United Hope Foundation?</h1>
        <p style="padding: 10px" >For more than 23 years, United Hope Foundation has been the trusted  <br> charity, informing, inspiring and connecting charities and donors,<br> with the causes they care about.<br> We have facilitated over $2 billion in giving.</p>


    </div>

</div>
<div class="our">
    <div style="margin-left: 40px">
        <img src="../imgg/non-profit-organization.png" class="mission">
        <h3 class="mission1"> Our Mission</h3>
        <p class="mission2">To inform, inspire, and connect donors and charities, and to democratize access to effective technology and education in the charitable sector.</p>
    </div>

    <div>
        <img src="../imgg/vision.png" class="mision">
        <h3 class="mission1"> Our Vision</h3>
        <p class="mission2">We envision a society in which all people are committed to giving and participating in the charitable sector, and in which all charities, regardless of size, have the capacity to increase their impact.</p>
    </div>

    <div>
        <img src="../imgg/team.png" class="mision">
        <h3 class="mission6"> Our Strength is Our Team</h3>
        <p class="mission2">Established in 1997 in Nablus ,Palestine, United Hope Foundation Residential School has educated hundreds of students, who have gone on to successful careers in various fields.</p>
    </div>
</div>
<div style="margin-top: 100px"> <img style="width: 100%;" src="../imgg/fasel.png"> </div>

<div class="wewe">
    <div id="squareback">
        <img src="../imgg/15.jpg" id="imgsquare">
    </div>
    <div style="width:500px " id="paraaf">
        <h1 > Our History is Achievement </h1>
        <p> United Hope Foundation has a rich history rooted in a passion for creating a positive impact in communities around the globe. Founded in 1997, we embarked on a mission to Help people in need, providing support and resources to those facing challenging circumstances.

            Over the years, we have evolved and grown, expanding our reach and impact across Africa, Asia, and Latin America.<br> Our journey has been marked by significant milestones such as establishing sustainable development projects in rural areas, responding to major humanitarian crises, and forming partnerships with local organizations. We have faced challenges such as overcoming logistical hurdles in disaster zones and ensuring the delivery of aid to remote regions, but our commitment has never wavered.
            <br> United Hope Foundation has remained committed to our core values of integrity, transparency, inclusivity, and compassion. These principles guide us in every endeavor as we strive to make a positive difference in the lives of those we serve.
            <br>
            From humble beginnings to becoming a trusted nonprofit organization renowned for our humanitarian aid efforts and community development programs, we have remained steadfast in our dedication to empowering individuals and communities to build a better future.
            <br> <b>Thank you for being a part of our story.</b>
        </p>

    </div>
</div>
<div class="horizantal" id="paraaf">
    <div class="w1">  <h2 class="blue"> Learn More About Our Work at CanadaHelps!</h2>
        <p> United Hope Foundation develops affordable fundraising technology and provides free training and education for charities so that, regardless of size, all charities have the capacity to increase their impact and succeed in the digital age. Learn more about our work by watching this video.</p>

        <a aria-label="" class="btn btn--primary" href="https://www.youtube.com/watch?v=bI5SHGufoHs" target="_blank" rel="noopener">Watch Now</a>

    </div>
    <div class="video-container">
        <!-- Embed your video using an iframe -->
        <iframe width="550"  src="https://www.youtube.com/embed/bI5SHGufoHs" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>

    </div>
</div>

<h1 class="ourteamtitle"> </h1>
<div class="ourteam">
    <div class="flex-team-members">
        <div class="teamMembers">
            <div class="team-member">

            </div>
        </div>
    </div>
</div>
<img src="https://www.canadahelps.org/media/20220419_Subtraction_2.png" alt="" width="100%">

<div style="display: flex;
    justify-content:space-evenly;
    width: 100%;" id="paraaf"><h2>Why choose United Hope Foundation?</h2></div>
<div class="why-rtw">
    <div class="content">
        <img src="../imgg/family-technology-people-concept-happy-smiling-young-daughter-with-tablet-pc-computer-senior-mother-sitting-park-bench_380164-182126.jpg" style="width: 400px ; border-radius: 310px;">
        <p class="padd">United Hope Foundation has a rich history rooted in <br> . Founded in 1997, we embarked on a mission to <br>Help pepoel.<br>
            Over the years, we have evolved and grown, expanding our reach and impact <br>across . Our journey has been marked<br> by [highlight significant milestones, achievements, or challenges faced].<br>
            United Hope Foundation has remained committed to our core values of list<br> core values such as integrity, transparency, inclusivity, etc.. These principles guide<br> us in every endeavor as we strive to make a positive difference in the lives of <br>those we serve.</p>
    </div>
</div>
<div class="why-rtw" id="paraaf">
    <div class="content">
        <p class="padd">United Hope Foundation has a rich history rooted in <br> . Founded in , we embarked on a mission to <br>Help pepoel.<br>
            Over the years, we have evolved and grown, expanding our reach and impact <br>across many regions, countries, or communities served. Our journey has been marked<br> by milestones, achievements, or challenges faced.<br>
            United Hope Foundation has remained committed to our core values of list<br> core values such as integrity, transparency, inclusivity, etc.. These principles guide<br> us in every endeavor as we strive to make a positive difference in the lives of <br>those we serve.</p>
        <img src="../imgg/saaa.JPG" style="width: 300px">
    </div>
</div>

<div> <img src="../imgg/fasel.png"></div>

<div class="content1">
    <img src="../imgg/group-teenage-boys-girl-school-friends-standing-together-friendship-concept-flat-style_178650-32149.jpg" style="padding-left: 80px ;width: 700px; height: auto; margin-top: 100px">
    <div class="content-details">
        <h1 style="padding-bottom: 40px ; ">At a Glance</h1>
        <div class="content-arrow">
            <img src="https://www.canadahelps.org/media/20230824_aboutus_018.png">
            <p>Over 4,697,401 people have donated more than $3,090,131,892</p>
        </div>
        <div class="content-arrow">
            <img src="https://www.canadahelps.org/media/20230824_aboutus_018.png">
            <p>Trusted by Canadians for 23 years</p>
        </div>
        <div class="content-arrow">
            <img src="https://www.canadahelps.org/media/20230824_aboutus_018.png">
            <p>More than 30,000 charities depend on CanadaHelps’ fundraising technology</p>
        </div>
        <div class="content-arrow">
            <img src="https://www.canadahelps.org/media/20230824_aboutus_018.png">
            <p>Canadians can donate to every charity in Canada – over 86,000 charities</p>
        </div>
    </div>
</div>

<div style="max-width: 670px; margin-left: 40%; margin-bottom: 30px;margin-top: 100px">
    <h2 >Want to Learn More?</h2>

</div>
<div  >
    <button class="connectus-button" onclick="window.location.href='connectus.php';">Connect Us</button>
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
</script>

<script src="login.js"></script>
</body>
</html>