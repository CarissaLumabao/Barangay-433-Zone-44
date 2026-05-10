<?php
require_once("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $role = $_POST['role'];

    if (empty($username) || empty($email) || empty($phone_number) || empty($role)) {
        echo "All fields are required!";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
        exit();
    }

    // Update user profile using username as identifier
    $sql = "UPDATE server SET email = ?, phone_number = ?, role = ? WHERE username = ?";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo "Prepare failed: " . $conn->error;
        exit();
    }

    // Correct order: email, phone_number, role, username
   $stmt->bind_param("ssss", $email, $phone_number, $role, $username);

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
