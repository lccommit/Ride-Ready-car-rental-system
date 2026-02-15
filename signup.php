<?php
    // signup.php
    include ("db_connection.php");

    // Step 2: Handle the form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get form data
        $username = $_POST['username1'];
        $email = $_POST['email'];
        $password = $_POST['password1'];
        $confirm_password = $_POST['re_password'];

        // Ensure passwords match
        if ($password !== $confirm_password) {
            echo "Passwords do not match!";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $date = date('d-m-y h:i:s');

            // Step 3: Prepare and bind the SQL statement
            $stmt = $conn->prepare("INSERT INTO sign_up (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);  // 'sss' means all three parameters are strings

            // Step 4: Execute the statement
            if ($stmt->execute()) {
                echo '<script>
                    alert("Registration successful");
                    window.location.href = "registered_user.php";
                </script>';
            } else {
                echo '<script>
                    alert("Registration unsuccessful");
                    
                </script>';
            }   

            // Close the statement
            $stmt->close();
        }
    }

// Close the connection
$conn->close();
?>