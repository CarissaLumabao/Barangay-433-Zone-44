<?php

session_start();

// Unset the specific session variable
unset($_SESSION['server']);

// Optionally, you can destroy the session entirely if you need to
// session_destroy();

header("Location: http://localhost/Server/server-login.php");

exit();

?>