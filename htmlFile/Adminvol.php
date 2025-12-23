<?php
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

// Fetch programs for dropdown
$programsQuery = "SELECT program_id, program_name FROM program";
$programsResult = $conn->query($programsQuery);

$roles = ['Volunteer', 'Asked to be Volunteer'];
$placeholders = implode(',', array_fill(0, count($roles), '?'));
$stmt = $conn->prepare("SELECT * FROM users WHERE role IN ($placeholders)");
$types = str_repeat('s', count($roles));
$stmt->bind_param($types, ...$roles);

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Data</title>
    <link rel="stylesheet" href="../CssFile/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #eff8fb;
        }

        .containerr {
            padding: 20px;
            margin: auto;
            max-width: 1200px;
            margin-top: 200px;
        }

        .buttons {
            margin-top: 20px;
            text-align: center;
        }

        .buttons button {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
        }

        .buttons button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }

        img {
            max-width: 100px;
            height: auto;
        }

        /* Popup Window Styles */
        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }

        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            text-align: center;
        }

        .popup-content input, .popup-content button {
            margin: 10px 0;
            padding: 10px;
            width: 70%;
        }

        .close-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        /* Add this to your existing CSS */
        tr.selected {
            background-color: #f2f2f2;
        }

    </style>
</head>
<body>
<div class="container">
    <img src="../imgg/LK.png" class="logo">
    <button class="hamburger" id="hamburger">&#9776;</button>
    <ul>
        <li><a href="Admin.php">Profile</a></li>
        <li><a href="#">Pages</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="AdminShop.php">Charity Shop</a></li>
                    <li><a href="AdminEvent.php">Event</a></li>
                    <li><a href="Adminvol.php">Volunteers</a></li>
                </ul>
            </div>
        </li>
        <li><a href="Admailfeed.php">Feedback</a></li>
        <li class="login-item">
            <div>
                <button class="login-button" onclick="location.href='login.html'">Log out</button>
            </div>
        </li>
    </ul>
</div>

<div class="containerr">
    <h2>Volunteer Information</h2>
    <table>
        <thead>
        <tr>
            <th>Select</th>
            <th>User ID</th>
            <th>User Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Role</th>
            <th>Country</th>
            <th>City</th>
            <th>Availability</th>
            <th>Program Name</th>
            <th>Image</th>
            <th>Action</th> <!-- Adding column for action -->
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $base64Image = base64_encode($row["image"]);
                $imageSrc = "data:image/jpeg;base64," . $base64Image;

                echo "<tr data-user-id='" . htmlspecialchars($row["User_id"], ENT_QUOTES, 'UTF-8') . "'>
                        <td><input type='checkbox' class='user-checkbox'></td>
                        <td>" . htmlspecialchars($row["User_id"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["User_name"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["email"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["password"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["role"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["country"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["city"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["availability"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td>" . htmlspecialchars($row["program_id"], ENT_QUOTES, 'UTF-8') . "</td>
                        <td><img src='" . $imageSrc . "' alt='User Image'></td>
                     <td>";
                if ($row["role"] == "Asked to be Volunteer") {
                    echo "<button onclick=\"updateRole(" . $row["User_id"] . ")\">Approve</button>";
                }
                echo "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='11'>No results found</td></tr>";
        }
        $stmt->close();
        $conn->close();
        ?>
        </tbody>
    </table>



    <script>
        function updateRole(userId) {
            if (confirm('Are you sure you want to approve this volunteer?')) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "update_role.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        alert(xhr.responseText);
                        location.reload(); // Reload the page to see the changes
                    }
                };
                xhr.send("user_id=" + userId);
            }
        }
    </script>
    <div class="buttons">
        <button onclick="showPopup()">Add User</button>
        <button onclick="deleteSelectedUsers()">Delete User</button>
        <button onclick="showUpdatePopup()">Update User</button>
    </div>
</div>


<!-- Popup Window -->
<div id="updatePopup" class="popup">
    <div class="popup-content">
        <span class="close-btn" onclick="closeUpdatePopup()">×</span>
        <h2>Update User Information</h2>
        <form id="updateUserForm" method="POST" action="update_user.php">
            <input type="hidden" id="updateUserId" name="user_id">
            <input type="text" id="updateUsername" name="username" placeholder="User Name" required>
            <input type="email" id="updateEmail" name="email" placeholder="Email" required>
            <input type="password" id="updatePassword" name="password" placeholder="Password" required>
            <input type="text" id="updateCountry" name="country" placeholder="Country" required>
            <input type="text" id="updateCity" name="city" placeholder="City" required>
            <input type="text" id="updateAvailability" name="availability" placeholder="Availability" required>
            <select id="updateProgram" name="program_id" required></select>
            <button type="submit">Update User</button>
        </form>
    </div>
</div>


<script>
    function showUpdatePopup() {
        document.getElementById('updatePopup').style.display = 'flex';
    }

    function closeUpdatePopup() {
        document.getElementById('updatePopup').style.display = 'none';
    }

    function fetchUserData(userId) {
        fetch('fetch_user_data.php?user_id=' + userId)
            .then(response => response.json())
            .then(data => {
                document.getElementById('updateUserId').value = data.User_id;
                document.getElementById('updateUsername').value = data.User_name;
                document.getElementById('updateEmail').value = data.email;
                document.getElementById('updatePassword').value = data.password;
                document.getElementById('updateCountry').value = data.country;
                document.getElementById('updateCity').value = data.city;
                document.getElementById('updateAvailability').value = data.availability;
                document.getElementById('updateProgram').value = data.program_id;
                showUpdatePopup();
            })
            .catch(error => console.error('Error fetching user data:', error));
    }

    document.getElementById('updateUserForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);

        fetch('update_user.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.text())
            .then(data => {
                alert(data);
                location.reload();
            })
            .catch(error => console.error('Error updating user:', error));
    });
</script>

<!-- Popup Window -->
<div id="popup" class="popup">
    <div class="popup-content">
        <span class="close-btn" onclick="closePopup()">×</span>
        <h2>Add New User</h2>
        <form id="addUserForm" method="POST" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="User Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="country" placeholder="Country" required>
            <input type="text" name="city" placeholder="City" required>
            <select name="program_id" id="programSelect" required>
                <?php if ($programsResult->num_rows > 0) {
                    while ($program = $programsResult->fetch_assoc()) {
                        echo "<option value='" . $program['program_id'] . "'>" . $program['program_name'] . "</option>";
                    }
                } ?>
            </select>
            <select name="availability" required>
                <option value="Weekdays">Weekdays</option>
                <option value="Evenings">Evenings</option>
                <option value="Weekends">Weekends</option>
                <option value="Flexible">Flexible</option>
                <option value="On-call">On-call</option>
            </select>
            <input type="file" name="image" accept="image/*" required>
            <button type="submit">Add User</button>
            <button type="button" onclick="closePopup()">Close</button>
        </form>
    </div>
</div>

<script>
    function showPopup() {
        document.getElementById('popup').style.display = 'flex';
    }

    function closePopup() {
        document.getElementById('popup').style.display = 'none';
    }

    document.getElementById('addUserForm').addEventListener('submit', function(event) {
        event.preventDefault();

        var formData = new FormData(this);

        fetch('add_user.php', {

            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('User added successfully');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

    function updateRole(userId) {
        if (confirm('Are you sure you want to approve this volunteer?')) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "update_role.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert(xhr.responseText);
                    location.reload();
                }
            };
            xhr.send("user_id=" + userId);
        }
    }

    function deleteSelectedUsers() {
        const selectedUsers = document.querySelectorAll('tr.selected');
        const userIds = Array.from(selectedUsers).map(row => row.getAttribute('data-user-id'));

        if (userIds.length > 0 && confirm('Are you sure you want to delete selected users?')) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "delete_user.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert(xhr.responseText);
                    location.reload();
                }
            };
            xhr.send("user_ids=" + JSON.stringify(userIds));
        } else {
            alert("No users selected.");
        }
    }

    function toggleRowSelection(row) {
        row.classList.toggle('selected');
    }

    document.querySelectorAll('table tbody tr').forEach(row => {
        row.addEventListener('click', function() {
            this.classList.toggle('selected');
        });
    });

    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const row = this.closest('tr');
            if (this.checked) {
                row.classList.add('selected');
            } else {
                row.classList.remove('selected');
            }
        });
    });



    function fetchUserData(userId) {
        fetch('fetch_user_data.php?user_id=' + userId)
            .then(response => response.json())
            .then(data => {
                document.getElementById('updateUserId').value = data.User_id;
                document.getElementById('updateUsername').value = data.User_name;
                document.getElementById('updateEmail').value = data.email;
                document.getElementById('updatePassword').value = data.password;
                document.getElementById('updateCountry').value = data.country;
                document.getElementById('updateCity').value = data.city;
                document.getElementById('updateAvailability').value = data.availability;
                document.getElementById('updateProgram').value = data.program_id;
                showUpdatePopup();
            })
            .catch(error => console.error('Error fetching user data:', error));
    }

    document.getElementById('updateUserForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);

        fetch('update_user.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.text())
            .then(data => {
                alert(data);
                location.reload();
            })
            .catch(error => console.error('Error updating user:', error));
    });

    function updateRole(userId) {
        if (confirm('Are you sure you want to approve this volunteer?')) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "update_role.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert(xhr.responseText);
                    location.reload();
                }
            };
            xhr.send("user_id=" + userId);
        }
    }

    function deleteSelectedUsers() {
        const selectedUsers = document.querySelectorAll('tr.selected');
        const userIds = Array.from(selectedUsers).map(row => row.getAttribute('data-user-id'));

        if (userIds.length > 0 && confirm('Are you sure you want to delete selected users?')) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "delete_user.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert(xhr.responseText);
                    location.reload();
                }
            };
            xhr.send("user_ids=" + JSON.stringify(userIds));
        } else {
            alert("No users selected.");
        }
    }

    function toggleRowSelection(row) {
        row.classList.toggle('selected');
    }

    document.querySelectorAll('table tbody tr').forEach(row => {
        row.addEventListener('click', function() {
            this.classList.toggle('selected');
        });
    });

    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const row = this.closest('tr');
            if (this.checked) {
                row.classList.add('selected');
            } else {
                row.classList.remove('selected');
            }
        });
    });




    document.querySelectorAll('table tbody tr').forEach(row => {
        row.addEventListener('click', function() {
            this.classList.toggle('selected');
        });
    });
    document.querySelector('.buttons .update-button').addEventListener('click', function() {
        const selectedRow = document.querySelector('tr.selected');
        if (selectedRow) {
            const userId = selectedRow.getAttribute('data-user-id');
            fetchUserData(userId);
        } else {
            alert('Please select a user to update.');
        }
    });

    function fetchUserData(userId) {
        fetch('fetch_user_data.php?user_id=' + userId)
            .then(response => response.json())
            .then(data => {
                document.getElementById('updateUserId').value = data.User_id;
                document.getElementById('updateUsername').value = data.User_name;
                document.getElementById('updateEmail').value = data.email;
                document.getElementById('updatePassword').value = data.password;
                document.getElementById('updateCountry').value = data.country;
                document.getElementById('updateCity').value = data.city;
                document.getElementById('updateAvailability').value = data.availability;
                document.getElementById('updateProgram').value = data.program_id;
                showUpdatePopup();
            })
            .catch(error => console.error('Error fetching user data:', error));
    }
    document.getElementById('updateUserForm').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);

        fetch('update_user.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.text())
            .then(data => {
                alert(data);
                location.reload();
            })
            .catch(error => console.error('Error updating user:', error));
    });

</script>
</script>
</body>
</html>