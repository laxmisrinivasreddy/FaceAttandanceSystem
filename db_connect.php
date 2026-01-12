<?php
$servername = "sql306.infinityfree.com";
$username = "if0_39852810";
$password = "Srinivas2907";
$database = "if0_39852810_srinivas";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
