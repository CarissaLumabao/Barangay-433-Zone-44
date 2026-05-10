<?php
require_once("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];

    if (empty($username) || empty($email) || empty($phone_number)) {
        echo "All fields are required!";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit();
    }

    // Update based on the current username (you can change this logic to use session-based ID instead)
    $sql = "UPDATE server SET email = ?, phone_number = ? WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $email, $phone_number, $username);

    if ($stmt->execute()) {
        echo "Profile updated successfully.";
    } else {
        echo "Error updating profile: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
