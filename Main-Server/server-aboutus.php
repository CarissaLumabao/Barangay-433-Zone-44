<?php
require_once('phpexecution/dbconnect.php'); // Database connection

$query = "SELECT * FROM executives";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="server-css/server-dashboards1.css">
</head>
<body>

    <h2>About Us</h2>

    <!-- About Us Section -->
    <div id="about-us-section">
        <?php include('aboutus.html'); ?>
    </div>

    <!-- Executives Section -->
    <h2>Barangay Executives</h2>
    <div id="executives">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='executive'>";
                echo "<img src='" . $row['photo'] . "' alt='" . $row['name'] . "' width='100'>";
                echo "<h3>" . $row['name'] . "</h3>";
                echo "<p>" . $row['position'] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No executives found.</p>";
        }
        ?>
    </div>

</body>
</html>
