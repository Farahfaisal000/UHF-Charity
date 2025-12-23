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

// Handle form submission to update an event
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
    <style>
        /* Your CSS styles here */
    </style>
    <script>
        var modal;

        function openModal() {
            modal = document.getElementById("editEventModal");
            modal.style.display = "block";
        }

        function closeModal(modalId) {
            modal = document.getElementById(modalId);
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }

        function editEvent(event_id, name, date, time, description, location) {
            modal = document.getElementById("editEventModal");
            modal.style.display = "block";

            document.getElementById('edit_event_id').value = event_id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_date').value = date;
            document.getElementById('edit_time').value = time;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_location').value = location;
        }
    </script>
</head>
<body>
<div class="container">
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

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return confirmDeletion();">
        <table>
            <thead>
            <tr>
                <th><input type="checkbox" id="select-all" onclick="toggleSelectAll()"></th>
                <th>Event ID</th>
                <th>Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Description</th>
                <th>Location</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><input type='checkbox' name='selected_events[]' value='" . htmlspecialchars($row["event_id"]) . "'></td>";
                    echo "<td>" . htmlspecialchars($row["event_id"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["date"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["time"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["description"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["location"]) . "</td>";
                    echo "<td><img class='event-image' src='data:image/jpeg;base64," . base64_encode($row['image']) . "' alt='Event Image'></td>";
                    echo "<td><button type='button' onclick='editEvent(" . htmlspecialchars($row["event_id"]) . ", \"" . htmlspecialchars($row["name"]) . "\", \"" . htmlspecialchars($row["date"]) . "\", \"" . htmlspecialchars($row["time"]) . "\", \"" . htmlspecialchars($row["description"]) . "\", \"" . htmlspecialchars($row["location"]) . "\")'>Edit</button></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9'>No events found</td></tr>";
            }
            ?>
            </tbody>
        </table>
        <button class="btn" type="button" onclick="editSelectedEvent()">Edit Selected Event</button>
    </form>

    <!-- The Modal for Editing Event -->
    <div id="editEventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editEventModal')">&times;</span>
            <form id="editForm" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <h3>Edit Event</h3>
                <input type="hidden" id="edit_event_id" name="edit_event_id">
                <label for="edit_name">Name:</label><br>
                <input type="text" id="edit_name" name="edit_name" required><br><br>
                <label for="edit_date">Date:</label><br>
                <input type="date" id="edit_date" name="edit_date" required><br><br>
                <label for="edit_time">Time:</label><br>
                <input type="time" id="edit_time" name="edit_time" required><br><br>
                <label for="edit_description">Description:</label><br>
                <textarea id="edit_description" name="edit_description" rows="4" cols="50" required></textarea><br><br>
                <label for="edit_location">Location:</label><br>
                <input type="text" id="edit_location" name="edit_location" required><br><br>
                <button type="submit" name="update_event">Update Event</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>

<?php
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

// Close connection
$conn->close();
?>
