<?php
require_once('phpexecution/uniretrieve.php'); // Ensure database connection

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepare the DELETE query
    $query = "DELETE FROM officials WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "error: Invalid ID";
}
?>
