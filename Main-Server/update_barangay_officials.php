<?php
require_once('phpexecution/db_connection.php'); // Ensure database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $photo = $_POST['photo'];

    if (empty($id) || empty($name) || empty($position)) {
        die("All fields are required.");
    }

    if (!empty($_FILES['photo']['name'])) {
        $photo = basename($_FILES['photo']['name']);
        $target = "C:/xampp/htdocs/Barangay/css/pictures/aboutus/" . $photo; // <-- Updated upload path

        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        $fileExt = strtolower(pathinfo($photo, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExtensions)) {
            die("Invalid file type. Only JPG, JPEG, and PNG files are allowed.");
        }

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            die("Error uploading file.");
        }

        $query = "UPDATE officials SET name=?, position=?, photo=? WHERE id=?";
    } else {
        $query = "UPDATE officials SET name=?, position=? WHERE id=?";
    }

    $stmt = mysqli_prepare($conn, $query);

    if (!empty($_FILES['photo']['name'])) {
        mysqli_stmt_bind_param($stmt, "sssi", $name, $position, $photo, $id);
    } else {
        mysqli_stmt_bind_param($stmt, "ssi", $name, $position, $id);
    }

    if (!mysqli_stmt_execute($stmt)) {
        die("Error updating record: " . mysqli_error($conn));
    }

    $officials = mysqli_query($conn, "SELECT * FROM officials");
    if (!$officials) {
        die("Error fetching officials: " . mysqli_error($conn));
    }

    $filePath = "C:/xampp/htdocs/Barangay/aboutus.html";
    $htmlContent = file_get_contents($filePath);

    if ($htmlContent === false) {
        die("Error reading aboutus.html.");
    }

    $startMarker = "<!-- OFFICIALS START -->";
    $endMarker = "<!-- OFFICIALS END -->";

    $startPos = strpos($htmlContent, $startMarker);
    $endPos = strpos($htmlContent, $endMarker);

    if ($startPos === false || $endPos === false) {
        die("Error: Cannot find officials section markers in aboutus.html");
    }

    // -- Updated HTML structure following your CSS format --
    $newOfficialsSection = "$startMarker\n<div id='officials' class='officials-layout'>\n";

    while ($row = mysqli_fetch_assoc($officials)) {
        $photoUrl = "css/pictures/aboutus/{$row['photo']}?" . time(); // <-- Updated image path
        $newOfficialsSection .= "
        <div class='official'>
            <div class='official-image'>
                <img src='$photoUrl' alt='{$row['name']}'>
            </div>
            <div class='official-info'>
                <h3>{$row['name']}</h3>
                <p>{$row['position']}</p>
            </div>
        </div>\n";
    }

    $newOfficialsSection .= "</div>\n$endMarker";

    $updatedHtml = substr_replace($htmlContent, $newOfficialsSection, $startPos, $endPos + strlen($endMarker) - $startPos);

    if (file_put_contents($filePath, $updatedHtml) === false) {
        die("Failed to update aboutus.html");
    }

    echo "<script>alert('Officials updated successfully!'); window.location.href='edit_barangay_officials.php';</script>";
}
?>
