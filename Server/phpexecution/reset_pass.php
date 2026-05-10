<?php
session_start();
require_once("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (!isset($_SESSION['reset_email'])) {
        echo "Session expired. Please try again.";
        exit;
    }

    $email = $_SESSION['reset_email'];

    if (strlen($new_password) < 8) {
        echo "Password must be at least 8 characters.";
    } elseif ($new_password !== $confirm_password) {
        echo "Passwords do not match.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE server SET password = ?, verification_code = NULL, code_expiry = NULL WHERE email = ?");
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute()) {
            echo "Password has been reset successfully.";
            session_unset();
            session_destroy();
        } else {
            echo "Failed to update password. Please try again.";
        }

        $stmt->close();
    }

    $conn->close();
}
?>
