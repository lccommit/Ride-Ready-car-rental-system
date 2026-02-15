<?php
    // signup.php
    include ("db_connection.php");

    // Get form data
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Query to check if the username and password exist in the database
        $sql = "SELECT * FROM sign_up WHERE username = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // If the user exists, return success
        if ($result->num_rows > 0) {
            echo "success";
        } else {
            echo "error";
        }

        $stmt->close();
    }

// Close the connection
$conn->close();
?>




