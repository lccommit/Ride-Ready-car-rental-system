<?php
// Include the database configuration file
require_once 'db_connection.php';

// SQL query to fetch all users
$sql = "SELECT id, username FROM sign_up";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Users</title>
    <style>
        /* Basic styling for the table */
        body {
            background-color: #FFFF66;
        }
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 1.0em;
            font-family: Arial, sans-serif;
            min-width: 400px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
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
    </style>
</head>
<body>
    <h2>Registered Users</h2>
    <?php
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Username</th></tr>";
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            // Use htmlspecialchars to prevent XSS attacks
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No users found.";
    }

    // Close the database connection
    $conn->close();
    ?>
</body>
</html>
