document.addEventListener("DOMContentLoaded", function() {
    const loginButton = document.querySelector(".login-button");
    const isLoggedIn = localStorage.getItem("isLoggedIn");
    const email = localStorage.getItem("email");
    const username = extractUsername(email);

    if (isLoggedIn === "true" && email) {
        loginButton.textContent = username;
        loginButton.onclick = function() {
            if (loginButton.textContent === "Log out") {
                localStorage.setItem("isLoggedIn", "false");
                location.href = 'logout.php';
            } else {
                loginButton.textContent = username;
            }
        };
    }
});

// دالة لاستخراج الجزء الذي يسبق @ من البريد الإلكتروني
function extractUsername(email) {
    if (typeof email === 'string' && email.includes('@')) {
        return email.split('@')[0];
    } else {
        console.log("Invalid email format.");
        return null;
    }
}


// Toggle dropdown menu visibility
function toggleUserMenu() {
    const menu = document.getElementById('userDropdown');
    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
}

// Close dropdown menu when clicking outside
document.addEventListener('click', function(event) {
    const userButton = document.getElementById('userButton');
    const menu = document.getElementById('userDropdown');
    if (!userButton.contains(event.target)) {
        menu.style.display = 'none';
    }
});

// Redirect to login if not logged in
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