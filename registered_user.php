<?php
// Start the session
session_start();

// Include the database configuration file
require_once 'db_connection.php';

// Fetch all users from the database
$sql = "SELECT id, username, email FROM sign_up ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
    <style>
        /* Basic styling for the table */
        body {
            font-family: Arial, sans-serif;
            background-color: #FFFF66;
            padding: 20px;
        }
        h2 {
            color: #333333;
        }
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 1.0em;
            font-family: Arial, sans-serif;
            min-width: 400px;
            background-color: #ffffff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
            margin-left: auto;
            margin-right: auto;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #dddddd;
            text-align: left;
        }
        th {
            background-color: #FF9900;
            color: #000000;
        }
        tr:nth-child(even) {
            background-color: #FFFFCC;
        }
        .container {
            text-align: center;
        }
        .logout {
            margin: 20px 0;
        }
        a {
            color: #009879;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Registered Users</h2>

    <!-- Optional: Logout Link -->
    <!-- Uncomment if you have a logout system -->
    <!-- <div class="logout">
        <a href="logout.php">Logout</a>
    </div> -->

    <?php
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th></tr>";
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found.</p>";
    }

    // Close the database connection
    $conn->close();
    ?>
</div>

</body>
</html>
