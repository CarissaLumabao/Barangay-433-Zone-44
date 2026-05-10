<?php

include 'db_connection.php'; // Your database connection file

$sql = "SELECT * FROM officials ORDER BY id ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="officials-card">';
        echo '<img src="uploads/' . $row['image'] . '" alt="Officials">';
        echo '<h3>' . $row['name'] . '</h3>';
        echo '<p>' . $row['position'] . '</p>';
        echo '</div>';
    }
} else {
    echo "<p>No officials found.</p>";
}

$conn->close();
?>
