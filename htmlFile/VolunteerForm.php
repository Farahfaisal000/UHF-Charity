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

$userData = [
    'email' => '',
    'phone_number' => '',
    'city' => '',
    'country' => '',
    'User_name' => ''
];

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $sql = "SELECT email, phone_number, city, country, User_name FROM users WHERE User_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userData = [
            'email' => $row['email'],
            'phone_number' => $row['phone_number'],
            'city' => $row['city'],
            'country' => $row['country'],
            'User_name' => $row['User_name']
        ];
    }
}

$programs = [];
$events = [];

$sqlPrograms = "SELECT program_name, program_id FROM program";
$resultPrograms = $conn->query($sqlPrograms);

if ($resultPrograms->num_rows > 0) {
    while ($row = $resultPrograms->fetch_assoc()) {
        $programs[] = ['name' => $row['program_name'], 'type' => 'Program', 'id' => $row['program_id']];
    }
}

$sqlEvents = "SELECT name, event_id FROM event";
$resultEvents = $conn->query($sqlEvents);

if ($resultEvents->num_rows > 0) {
    while ($row = $resultEvents->fetch_assoc()) {
        $events[] = ['name' => $row['name'], 'type' => 'Event', 'id' => $row['event_id']];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>United Hope Foundation</title>
    <link rel="stylesheet" href="../CssFile/volunteer.css">
</head>
<body>

<div class="form11" id="volForm">
    <img src="../imgg/ff.jpg" alt="form" class="form-img">
    <form action="submit_volunteer.php" method="POST">
        <p class="form2">Volunteer Name:</p>
        <label class="firstnamelap" for="Donorfirst">First Name</label>
        <input class="nameinput" type="text" id="Donorfirst" name="Donorfirst" value="<?php echo isset($userData['User_name']) ? $userData['User_name'] : ''; ?>" required>

        <label class="firstnamelap" for="Donorlast">Phone number</label>
        <input class="nameinput" type="text" id="Donorlast" name="Donorlast" value="<?php echo isset($userData['phone_number']) ? $userData['phone_number'] : ''; ?>" required>

        <label class="form2" for="Donoremail">Email:</label>
        <input class="forminput" type="email" id="Donoremail" name="Donoremail" value="<?php echo isset($userData['email']) ? $userData['email'] : ''; ?>" <?php echo isset($userData['email']) ? 'readonly' : ''; ?> required>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <p>Please <a href="login.php">login</a> to fill in your details.</p>
        <?php endif; ?>

        <p class="form2">Volunteer Address:</p>
        <label class="firstnamelap">Your Country</label>
        <select id="hf" class="nameinput" name="hf">
            <option value="Palestine" <?php echo isset($userData['country']) && $userData['country'] === 'Palestine' ? 'selected' : ''; ?>>Palestine</option>
            <option value="Albania" <?php echo isset($userData['country']) && $userData['country'] === 'Albania' ? 'selected' : ''; ?>>Albania</option>
            <option value="Algeria" <?php echo isset($userData['country']) && $userData['country'] === 'Algeria' ? 'selected' : ''; ?>>Algeria</option>
        </select>

        <label class="firstnamelap" for="Donorcity">Your City</label>
        <input class="nameinput" type="text" id="Donorcity" name="Donorcity" value="<?php echo isset($userData['city']) ? $userData['city'] : ''; ?>" required>

        <label class="firstnamelap">Your Availability</label>
        <select class="nameinput" name="availability">
            <option value="Weekdays">Weekdays</option>
            <option value="Evenings">Evenings</option>
            <option value="Weekends">Weekends</option>
            <option value="Flexible">Flexible</option>
            <option value="On-call">On-call</option>
        </select>

        <label class="firstnamelap" for="ProgramEvent">Program/Event</label>
        <select class="nameinput" name="ProgramEvent">
            <?php
            $combined = array_merge($programs, $events);
            foreach ($combined as $item): ?>
                <option value="<?php echo $item['id']; ?>" data-type="<?php echo $item['type']; ?>">
                    <?php echo $item['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input class="resett" type="submit" value="Submit">
        <input class="resett" type="reset" value="Reset">
    </form>
</div>

<script>
    document.querySelector('select[name="ProgramEvent"]').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var type = selectedOption.getAttribute('data-type');
        alert('Selected: ' + selectedOption.text + ' (Type: ' + type + ')');
    });
</script>

</body>
</html>