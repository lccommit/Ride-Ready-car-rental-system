<?php
// db_connection.php
$servername = "localhost"; // set your servername
$username = "root"; // Set your MySQL username
$password = ""; // Set your MySQL password
$database = "car_rental"; //set your database

// create connection
$conn = new mysqli($servername, $username, $password, $database);

// check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
//echo "Connected Successfully";

$sql = "CREATE TABLE sign_up (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(10) NOT NULL,
    email VARCHAR(50) NOT NULL,
    password VARCHAR(12) NOT NULL
)";

?>