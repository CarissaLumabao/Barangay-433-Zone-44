<?php
include 'db_connection.php';

// Fetch data from the user_activity table
$query = "SELECT * FROM `user_activty` WHERE status ='Denied' ORDER BY timestamp DESC;";
$result = $conn->query($query);

// Check if there are any rows returned
if ($result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        $timestamp = new DateTime($row['timestamp']);
        $formatted_timestamp = $timestamp->format('d/m/Y, h:i A'); 
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["file_code"]) . "</td>";
        echo "<td>" . $formatted_timestamp . "</td>";
        echo "<td>" . htmlspecialchars($row["status"]) . "</td>";
        echo "<td>" . $formatted_timestamp . "</td>";
        echo "<td>" . htmlspecialchars($row["denied_by"]) . "</td>";
    }
} else {
    echo "<tr><td colspan='6'>No denied request/s found</td></tr>";
}

// Close the database connection
$conn->close();
?>

<!-- Add JavaScript code for confirmation -->
<script>
    function confirmAccept() {
        return confirm("Are you sure you want to accept this request?");
    }
</script>