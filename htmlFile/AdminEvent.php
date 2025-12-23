<?php
session_start();

// Database connection parameters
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

// Handle form submission to add an event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $image = addslashes(file_get_contents($_FILES['image']['tmp_name'])); // Handling image upload

    $sql = "INSERT INTO event (name, date, time, description, location, image) 
            VALUES ('$name', '$date', '$time', '$description', '$location', '$image')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "Event added successfully";
        header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid form resubmission
        exit();
    } else {
        $_SESSION['error_message'] = "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle delete event request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_selected_event'])) {
    $event_id = $_POST['selected_event'];

    if (!empty($event_id)) {
        $event_id = intval($event_id); // Ensure the ID is an integer to prevent SQL injection
        $sql = "DELETE FROM event WHERE event_id = $event_id";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['success_message'] = "Event deleted successfully";
            header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid form resubmission
            exit();
        } else {
            $_SESSION['error_message'] = "Error deleting event: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "No event selected for deletion.";
    }
}

// Handle update event request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_event'])) {
    $event_id = $_POST['edit_event_id'];
    $name = $_POST['edit_name'];
    $date = $_POST['edit_date'];
    $time = $_POST['edit_time'];
    $description = $_POST['edit_description'];
    $location = $_POST['edit_location'];

    $sql = "UPDATE event SET name='$name', date='$date', time='$time', description='$description', location='$location' WHERE event_id=$event_id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "Event updated successfully";
        header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid form resubmission
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating event: " . $conn->error;
    }
}

// SQL query to fetch events data
$sql = "SELECT * FROM event";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>United Hope Foundation</title>
    <link rel="icon" type="image" href="../imgg/sc.png" >
    <link rel="stylesheet" href="../CssFile/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .containerr {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            margin-top: 100px;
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
            background-color: #f2f2f2;
        }
        .event-image {
            max-width: 100px;
            max-height: 100px;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        .btn {
            display: inline-block;
            padding: 10px 32px;
            background-color: #333;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 16px;
            color: whitesmoke;
            margin-right: 15px;
            width: 170px;
            text-align: center;
        }
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 15px; /* Space between buttons */
            margin-bottom: 20px;
        }
        .btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
    <script>
        // Function to open modal for editing event
        function editSelectedEvent() {
            const checkbox = document.querySelector('input[name="selected_event"]:checked');
            if (!checkbox) {
                alert('Please select an event to edit.');
            } else {
                const eventId = checkbox.value;
                const eventName = checkbox.getAttribute('data-name');
                const eventDate = checkbox.getAttribute('data-date');
                const eventTime = checkbox.getAttribute('data-time');
                const eventDescription = checkbox.getAttribute('data-description');
                const eventLocation = checkbox.getAttribute('data-location');

                // Fill edit modal with selected event data
                document.getElementById('edit_event_id').value = eventId;
                document.getElementById('edit_name').value = eventName;
                document.getElementById('edit_date').value = eventDate;
                document.getElementById('edit_time').value = eventTime;
                document.getElementById('edit_description').value = eventDescription;
                document.getElementById('edit_location').value = eventLocation;

                // Show edit modal
                const modal = document.getElementById("editEventModal");
                modal.style.display = "block";
            }
        }

        // Function to close modal
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.style.display = "none";
        }

        // Function to open add event modal
        function openAddEventModal() {
            const modal = document.getElementById("addEventModal");
            modal.style.display = "block";
        }

        // Function to handle deletion of selected event
        function deleteSelectedEvent() {
            const form = document.getElementById('deleteForm');
            const checkbox = document.querySelector('input[name="selected_event"]:checked');
            if (!checkbox) {
                alert('Please select an event to delete.');
                return;
            }
            if (confirm('Are you sure you want to delete the selected event?')) {
                form.submit();
            }
        }

        // Ensure only one checkbox is selected at a time
        document.querySelectorAll('input[name="selected_event"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                document.querySelectorAll('input[name="selected_event"]').forEach(cb => {
                    if (cb !== this) cb.checked = false;
                });
            });
        });
    </script>
</head>
<body><div class="container">
    <img src="../imgg/LK.png" class="logo">
    <button class="hamburger" id="hamburger">&#9776;</button>
    <ul>
        <li><a href="Admin.php">Profile</a></li>
        <li><a href="#" style="color:#d9ae02">Pages</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="AdminShop.php">Charity Shop</a></li>
                    <li><a href="AdminEvent.php" style="color:#d9ae02">Event</a></li>
                    <li><a href="Adminvol.php">Volunteers</a></li>
                </ul>
            </div>
        </li>

        <li><a href="Admailfeed.php">Feedback</a></li>
        <li class="login-item">
            <div>
                <button class="login-button" onclick="location.href='index.php'">Log out</button>
            </div>
        </li>
    </ul>
</div>

<div class="containerr">
    <h2>Events</h2>

    <!-- Display success or error messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div style="color: green;"><?php echo $_SESSION['success_message']; ?></div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div style="color: red;"><?php echo $_SESSION['error_message']; ?></div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <!-- Events table -->
    <form id="deleteForm" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <table>
            <thead>
            <tr>
                <th>Select</th>
                <th>Event ID</th>
                <th>Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Description</th>
                <th>Location</th>
                <th>Image</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><input type='checkbox' name='selected_event' value='" . htmlspecialchars($row["event_id"]) . "' data-name='" . htmlspecialchars($row["name"]) . "' data-date='" . htmlspecialchars($row["date"]) . "' data-time='" . htmlspecialchars($row["time"]) . "' data-description='" . htmlspecialchars($row["description"]) . "' data-location='" . htmlspecialchars($row["location"]) . "'></td>";
                    echo "<td>" . htmlspecialchars($row["event_id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["date"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["time"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["description"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["location"]) . "</td>";
                    echo "<td><img class='event-image' src='data:image/jpeg;base64," . base64_encode($row['image']) . "' alt='Event Image'></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No events found</td></tr>";
            }
            ?>
            </tbody>
        </table>
        <input type="hidden" name="delete_selected_event" value="1">
    </form>

    <div class="btn-container">
        <button class="btn" onclick="openAddEventModal()">Add Event</button>
        <button class="btn" onclick="editSelectedEvent()">Edit Event</button>
        <button class="btn" onclick="deleteSelectedEvent()">Delete Event</button>
    </div>
</div>

<!-- Add Event Modal -->
<div id="addEventModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addEventModal')">&times;</span>
        <h2>Add Event</h2>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data">
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" required><br>
            <label for="date">Date:</label><br>
            <input type="date" id="date" name="date" required><br>
            <label for="time">Time:</label><br>
            <input type="time" id="time" name="time" required><br>
            <label for="description">Description:</label><br>
            <textarea id="description" name="description" required></textarea><br>
            <label for="location">Location:</label><br>
            <input type="text" id="location" name="location" required><br>
            <label for="image">Image:</label><br>
            <input type="file" id="image" name="image" required><br>
            <input type="hidden" name="add_event" value="1">
            <input type="submit" value="Add Event">
        </form>
    </div>
</div>

<!-- Edit Event Modal -->
<div id="editEventModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editEventModal')">&times;</span>
        <h2>Edit Event</h2>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <input type="hidden" id="edit_event_id" name="edit_event_id">
            <label for="edit_name">Name:</label><br>
            <input type="text" id="edit_name" name="edit_name" required><br>
            <label for="edit_date">Date:</label><br>
            <input type="date" id="edit_date" name="edit_date" required><br>
            <label for="edit_time">Time:</label><br>
            <input type="time" id="edit_time" name="edit_time" required><br>
            <label for="edit_description">Description:</label><br>
            <textarea id="edit_description" name="edit_description" required></textarea><br>
            <label for="edit_location">Location:</label><br>
            <input type="text" id="edit_location" name="edit_location" required><br>
            <input type="hidden" name="update_event" value="1">
            <input type="submit" value="Update Event">
        </form>
    </div>
</div>
</body>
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
</html>

<?php
// Close connection
$conn->close();
?>
