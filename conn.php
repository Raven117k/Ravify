<?php
$servername = "localhost";
$username   = "root";
$password   = ""; // replace with your actual password
$database   = "ravify";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
