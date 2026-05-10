<?php
session_start();

if (isset($_SESSION['server'])) {
    $role = $_SESSION['server']['role'];

    if ($role === 'superadmin') {
        echo '<script>';
        echo 'alert("Super Admin account is already logged in!");';
        echo 'window.location.href = "/Main-Server/mainadmin-dashboard.php";';
        echo '</script>';
    } else {
        echo '<script>';
        echo 'alert("Admin account is already logged in!");';
        echo 'window.location.href = "/Server/server-dashboard.php";';
        echo '</script>';
    }
    exit();
}
?>
