<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "id22155133_barangay433zone44";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>