<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $inputCode = trim($_POST['code']);

    // Query to get the stored code and expiry
    $stmt = $conn->prepare("SELECT verification_code, code_expiry FROM server WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($storedCode, $codeExpiry);
    $stmt->fetch();
    $stmt->close();

    if (!$storedCode) {
        echo "invalid";
        exit;
    }

    $now = date('Y-m-d H:i:s');

    if ($inputCode === $storedCode && $now <= $codeExpiry) {
        echo "valid";
    } else {
        echo "invalid";
    }

    $conn->close();
}
?>
