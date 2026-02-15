<?php
// Start the session to handle messages
session_start();

// Database configuration
$servername = "localhost";      // Replace with your server name
$username_db = "root"; // Replace with your database username
$password_db = ""; // Replace with your database password
$dbname = "car_rental";      // Replace with your database name

// Initialize variables
$delete_id = "";
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the ID field is set and not empty
    if (isset($_POST["id"]) && !empty(trim($_POST["id"]))) {
        $delete_id = trim($_POST["id"]);

        // Create a new MySQLi connection
        $conn = new mysqli($servername, $username_db, $password_db, $dbname);

        // Check the connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare the DELETE statement
        $stmt = $conn->prepare("DELETE FROM sign_up WHERE id = ?");
        if ($stmt) {
            // Bind the parameter (assuming id is an integer)
            $stmt->bind_param("i", $delete_id);

            // Execute the statement
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $message = "User with ID $delete_id has been successfully deleted.";
                } else {
                    $message = "No user found with ID $delete_id.";
                }
            } else {
                $message = "Error executing query: " . $stmt->error;
            }

            // Close the statement
            $stmt->close();
        } else {
            $message = "Error preparing statement: " . $conn->error;
        }

        // Close the connection
        $conn->close();
    } else {
        $message = "Please enter a valid User ID.";
    }

    // Store the message in the session to display after redirect
    $_SESSION['message'] = $message;

    // Redirect to the same page to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Retrieve the message from the session if available
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    // Unset the message after displaying
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete User</title>
    <style>
        /* Basic styling for the form */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 50px;
        }
        .container {
            background-color: #fff;
            padding: 20px 30px 30px 30px;
            border-radius: 5px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0px 0px 10px 0px #0000001a;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="number"], input[type="text"] {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0 20px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #ff4d4d;
            color: white;
            padding: 14px 20px;
            margin: 8px 0 0 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #e60000;
        }
        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 4px;
            background-color: #e7f3fe;
            color: #31708f;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Delete User</h2>

    <?php
    if (!empty($message)) {
        echo "<div class='message'>" . htmlspecialchars($message) . "</div>";
    }
    ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="id">User ID to Delete:</label>
        <input type="number" id="id" name="id" min="1" required placeholder="Enter User ID">

        <!-- Alternatively, you can provide options to delete by username or email -->
        <!--
        <label for="username">Username to Delete:</label>
        <input type="text" id="username" name="username" placeholder="Enter Username">

        <label for="email">Email to Delete:</label>
        <input type="text" id="email" name="email" placeholder="Enter Email">
        -->

        <input type="submit" value="Delete User">
    </form>
</div>

</body>
</html>
