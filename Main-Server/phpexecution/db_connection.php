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
$sql = "SELECT * FROM server WHERE username = 'admin' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc(); // $user will be used in your HTML form
} else {
    echo "No user found with username 'admin'";
}
?>