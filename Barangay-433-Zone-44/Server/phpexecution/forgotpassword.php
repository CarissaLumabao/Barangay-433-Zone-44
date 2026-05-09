<?php 
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require $_SERVER['DOCUMENT_ROOT'] . '/mail/Exception.php';
require $_SERVER['DOCUMENT_ROOT'] . '/mail/PHPMailer.php';
require $_SERVER['DOCUMENT_ROOT'] . '/mail/SMTP.php';

include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['forgot_email'];

    // Check if email exists
    $checkStmt = $conn->prepare("SELECT id FROM server WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        // ✅ Generate and store the code
        $code = rand(100000, 999999);
        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Store in database
        $updateStmt = $conn->prepare("UPDATE server SET verification_code = ?, code_expiry = ? WHERE email = ?");
        $updateStmt->bind_param("sss", $code, $expiry, $email);
        $updateStmt->execute();
        $updateStmt->close();

        // Optionally store in session for other uses
        $_SESSION['verification_code'] = $code;
        $_SESSION['reset_email'] = $email;

        // Send the email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->Port = 587;
            $mail->SMTPSecure = 'tls';
            $mail->SMTPAuth = true;
            $mail->Username = 'albanajeremie22@gmail.com';
            $mail->Password = 'udwionlhkmnlfojb';
            $mail->setFrom('albanajeremie22@gmail.com', 'Barangay 433 Zone 44');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Your Password Reset Code';
            $mail->Body = "Your verification code is: <strong>$code</strong>";

            $mail->send();

            echo "Code sent to your email.";
        } catch (Exception $e) {
            echo "Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "Email not found in our records.";
    }

    $checkStmt->close();
    $conn->close();
}
?>
