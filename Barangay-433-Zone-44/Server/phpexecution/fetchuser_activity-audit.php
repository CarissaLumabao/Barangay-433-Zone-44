<?php
include 'db_connection.php';

$query = "SELECT ID, name, file_code, file_id, status, timestamp, date_issued, reason, denied_by, reference_number, admin_name, admin_position, approved_by FROM user_activty";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {

    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['ID']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['file_code']}</td>";
        echo "<td>{$row['file_id']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "<td>{$row['timestamp']}</td>";
        echo "<td>{$row['date_issued']}</td>";
        echo "<td>{$row['reason']}</td>";
        echo "<td>{$row['denied_by']}</td>";
        echo "<td>{$row['reference_number']}</td>";
        echo "<td>{$row['admin_name']}</td>";
        echo "<td>{$row['admin_position']}</td>";
        echo "<td>{$row['approved_by']}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='13'>No data available</td></tr>";
}

// Close the database connection
mysqli_close($conn);
?>
