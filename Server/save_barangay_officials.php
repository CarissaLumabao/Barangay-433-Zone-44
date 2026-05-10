<?php
require_once('phpexecution/uniretrieve.php'); // Ensure DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $position = $_POST['position'];

    // Ensure uploads directory exists
    $target_dir = __DIR__ . "/uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Handle file upload
    if (!empty($_FILES["photo"]["name"])) {
        $target_file = $target_dir . basename($_FILES["photo"]["name"]);
        $relative_path = "uploads/" . basename($_FILES["photo"]["name"]);

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            // Insert into database
            $sql = "INSERT INTO officials (photo, name, position) VALUES ('$relative_path', '$name', '$position')";

            if ($conn->query($sql) === TRUE) {
                echo "success";
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            echo "File upload failed. Error code: " . $_FILES["photo"]["error"];
        }
    } else {
        echo "No file uploaded.";
    }
}
?>
