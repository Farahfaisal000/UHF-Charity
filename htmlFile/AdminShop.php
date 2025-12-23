<?php
session_start();

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "charity"; // Update to your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission for adding a product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $contact_us = $_POST['contact_us'];
    $owner = $_POST['owner'];
    $product_image = addslashes(file_get_contents($_FILES['product_image']['tmp_name'])); // Handle image upload

    // User information
    $user_name = $owner; // Use 'owner' as user_name
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
    $availability = "Ownerofshop"; // Default value
    $program_id = 1; // Default value
    $user_image = addslashes(file_get_contents($_FILES['user_image']['tmp_name'])); // Handle user image upload
    $phone_number = $_POST['phone_number'];

    // Add user to 'users' table
    $sql_user = "INSERT INTO users (User_name, email, password, role, availability, program_id, image, phone_number)
                 VALUES ('$user_name', '$email', '$password', 'user', '$availability', $program_id, '$user_image', '$phone_number')";

    if ($conn->query($sql_user) === TRUE) {
        $user_id = $conn->insert_id; // Get the inserted user ID

        // Add product to 'shop' table
        $sql_product = "INSERT INTO shop (name, description, price, contact_us, owner, image, user_id)
                        VALUES ('$product_name', '$description', '$price', '$contact_us', '$owner', '$product_image', '$user_id')";

        if ($conn->query($sql_product) === TRUE) {
            $_SESSION['success_message'] = "Product and user added successfully";
            header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid form resubmission
            exit();
        } else {
            $_SESSION['error_message'] = "Error adding product: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "Error adding user: " . $conn->error;
    }
}

// Handle delete product request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_selected_product'])) {
    $product_id = $_POST['selected_product'];

    if (!empty($product_id)) {
        $product_id = intval($product_id); // Ensure product ID is an integer to prevent SQL injection
        $sql = "DELETE FROM shop WHERE product_id = $product_id";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['success_message'] = "Product deleted successfully";
            header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid form resubmission
            exit();
        } else {
            $_SESSION['error_message'] = "Error deleting product: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "No product selected for deletion.";
    }
}

// Handle update product request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $product_id = $_POST['edit_product_id'];
    $product_name = $_POST['edit_product_name'];
    $description = $_POST['edit_description'];
    $price = $_POST['edit_price'];
    $contact_us = $_POST['edit_contact_us'];
    $owner = $_POST['edit_owner'];

    $sql = "UPDATE shop SET name='$product_name', description='$description', price='$price', contact_us='$contact_us', owner='$owner' WHERE product_id=$product_id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "Product updated successfully";
        header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid form resubmission
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating product: " . $conn->error;
    }
}

// SQL query to fetch product data
$sql = "SELECT * FROM shop";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop Management</title>
    <link rel="icon" type="image" href="../imgg/sc.png">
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
            margin-top: 80px;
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
            gap: 15px; /* space between buttons */
            margin-bottom: 20px;
        }
        .btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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
            background-color: rgba(0, 0, 0, 0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 60%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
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
            gap: 15px;
            margin-bottom: 20px;
        }
        .btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .form-container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background-color: #f9f9f9;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .form-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        .form-container label {
            display: block;
            margin-bottom: 10px;
        }
        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container input[type="email"],
        .form-container textarea,
        .form-container select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-container input[type="file"] {
            margin-top: 10px;
        }
        .form-container button[type="submit"] {
            background-color: #333;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        .form-container button[type="submit"]:hover {
            background-color: #555;
        }
        /* Modal styling */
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
            max-width: 600px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
    </style>
    <script>
        // Open add product modal
        function openAddProductModal() {
            document.getElementById('addProductModal').style.display = 'block';
        }

        // Open edit product modal and populate fields
        function editSelectedProduct() {
            const selectedProductId = document.querySelector('input[name="selected_product"]:checked');
            if (!selectedProductId) {
                alert('Please select a product to edit.');
            } else {
                const productId = selectedProductId.value;
                const productName = selectedProductId.dataset.name;
                const productDescription = selectedProductId.dataset.description;
                const productPrice = selectedProductId.dataset.price;
                const productContactUs = selectedProductId.dataset.contactus;
                const productOwner = selectedProductId.dataset.owner;

                // Set values in the edit modal
                document.getElementById('edit_product_id').value = productId;
                document.getElementById('edit_product_name').value = productName;
                document.getElementById('edit_description').value = productDescription;
                document.getElementById('edit_price').value = productPrice;
                document.getElementById('edit_contact_us').value = productContactUs;
                document.getElementById('edit_owner').value = productOwner;

                // Show the edit modal
                document.getElementById('editProductModal').style.display = 'block';
            }
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
    </script>
</head>
<body>
<div class="container">
    <img src="../imgg/LK.png" class="logo">
    <button class="hamburger" id="hamburger">&#9776;</button>
    <ul>
        <li><a href="Admin.php">Profile</a></li>
        <li><a href="#" style="color:#d9ae02">Pages</a>
            <div class="dropdown-menu">
                <ul>
                    <li><a href="AdminShop.php" style="color:#d9ae02">Charity Shop</a></li>
                    <li><a href="AdminEvent.php">Event</a></li>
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
    <h2>Shop Management</h2>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div style="color: green;"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div style="color: red;"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>



    <table>
        <tr>
            <th>Select</th>
            <th>Product Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Contact Us</th>
            <th>Owner</th>
            <th>Image</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <input type="radio" name="selected_product" value="<?php echo $row['product_id']; ?>"
                               data-name="<?php echo htmlspecialchars($row['name']); ?>"
                               data-description="<?php echo htmlspecialchars($row['description']); ?>"
                               data-price="<?php echo htmlspecialchars($row['price']); ?>"
                               data-contactus="<?php echo htmlspecialchars($row['contact_us']); ?>"
                               data-owner="<?php echo htmlspecialchars($row['owner']); ?>">
                    </td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td><?php echo htmlspecialchars($row['price']); ?></td>
                    <td><?php echo htmlspecialchars($row['contact_us']); ?></td>
                    <td><?php echo htmlspecialchars($row['owner']); ?></td>
                    <td><img class="event-image" src="data:image/jpeg;base64,<?php echo base64_encode($row['image']); ?>" alt="Product Image"></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No products available</td></tr>
        <?php endif; ?>
    </table>
    <div class="btn-container">
        <button class="btn" onclick="openAddProductModal()">Add Product</button>
        <button type="button" class="btn" onclick="editSelectedProduct()">Edit Product</button>
        <form action="" method="POST" style="display: inline;">
            <input type="hidden" name="delete_selected_product" value="1">
            <input type="hidden" id="selected_product_id_for_delete" name="selected_product">
            <button type="submit" class="btn" onclick="handleDeleteProduct()">Delete Product</button>
        </form>
    </div>
</div>

<!-- Add Product Modal -->
<div id="addProductModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addProductModal')">&times;</span>
        <h2>Add New Product</h2>
        <div class="form-container">
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="product_name">Product Name:</label>
            <input type="text" name="product_name" required><br>
            <label for="description">Description:</label>
            <textarea name="description" required></textarea><br>
            <label for="price">Price:</label>
            <input type="number" name="price" required><br>
            <label for="contact_us">Contact Us:</label>
            <input type="text" name="contact_us" required><br>
            <label for="owner">Owner:</label>
            <input type="text" name="owner" required><br>
            <label for="product_image">Image:</label>
            <input type="file" name="product_image" accept="image/*" required><br><br>

            <h3>Owner Information</h3>
            <label for="email">Email:</label>
            <input type="email" name="email" required><br>
            <label for="password">Password:</label>
            <input type="password" name="password" required><br>
            <label for="user_image">User Image:</label>
            <input type="file" name="user_image" accept="image/*" required><br><br>
            <label for="phone_number">Phone Number:</label>
            <input type="text" name="phone_number" required><br><br>

            <button type="submit" name="add_product">Add</button>
        </form>
    </div>
</div>
</div>
<!-- Edit Product Modal -->
<div id="editProductModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editProductModal')">&times;</span>
        <h2>Edit Product</h2>
        <div class="form-container">
        <form action="" method="POST">
            <input type="hidden" id="edit_product_id" name="edit_product_id"><br>
            <label for="edit_product_name">Product Name:</label>
            <input type="text" id="edit_product_name" name="edit_product_name" required><br>
            <label for="edit_description">Description:</label>
            <textarea id="edit_description" name="edit_description" required></textarea><br>
            <label for="edit_price">Price:</label>
            <input type="number" id="edit_price" name="edit_price" required><br>
            <label for="edit_contact_us">Contact Us:</label>
            <input type="text" id="edit_contact_us" name="edit_contact_us" required><br>
            <label for="edit_owner">Owner:</label>
            <input type="text" id="edit_owner" name="edit_owner" required><br>
            <button type="submit" name="update_product">Update</button>
        </form>
    </div>
</div>
</div>
<script>
    // Handle delete product request
    function handleDeleteProduct() {
        const selectedProductId = document.querySelector('input[name="selected_product"]:checked');
        if (!selectedProductId) {
            alert('Please select a product to delete.');
            return false; // Prevent form submission
        } else {
            document.getElementById('selected_product_id_for_delete').value = selectedProductId.value;
        }
    }
</script>
</body>
</html>

<?php
$conn->close();
?>
