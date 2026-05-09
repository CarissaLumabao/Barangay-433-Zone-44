<?php
include 'db_connection.php';
require_once('phpexecution/uniretrieve.php');

date_default_timezone_set('Asia/Manila');
$current_timestamp = date('Y-m-d H:i:s');

// Get current admin username from session
$admin_username = $conn->real_escape_string($_SESSION['server']['username']);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["accept"])) {
    $id = intval($_POST["id"]);
    $file_id = intval($_POST["file_id"]);
    $reason = $conn->real_escape_string($_POST["reason"]);
    $status = $conn->real_escape_string($_POST["status"]);
    $timestamp = $conn->real_escape_string($_POST["timestamp"]);
    $name = $conn->real_escape_string($_POST["name"]);
    $title = $conn->real_escape_string($_POST["file_code"]);

    // Optional: Verify ID exists
    $fetch_query = "SELECT file_code FROM user_activty WHERE id = $id";
    $fetch_result = $conn->query($fetch_query);
    $file_code = "";
    if ($fetch_result && $fetch_result->num_rows > 0) {
        $row = $fetch_result->fetch_assoc();
        $file_code = $row["file_code"];
    }

    $update_query = "UPDATE user_activty 
                     SET status = 'In Process', notified = 0, admin_name = '$admin_username'
                     WHERE id = $id AND status = '$status' AND timestamp = '$timestamp' AND reason = '$reason' AND name = '$name'";

    if ($conn->query($update_query) === TRUE) {
        $activity_message = "Your request for '$title' has been accepted by $admin_username.";
        $forwho = "user";
        $activity_insert_query = "INSERT INTO activity_log (user_id, message, forwho, timestamp) VALUES (?, ?, ?, ?)";
        $activity_stmt = $conn->prepare($activity_insert_query);
        $activity_stmt->bind_param("isss", $id, $activity_message, $forwho, $current_timestamp);
        $activity_stmt->execute();
        $activity_stmt->close();

        echo "<script>alert('File code " . htmlspecialchars($file_code) . " from user ID " . htmlspecialchars($id) . " status updated successfully.');
              window.location.href = '/Server/server-dashboard-onprocess.php';
              </script>";
    } else {
        echo "<script>alert('Error updating status: " . $conn->error . "');</script>";
    }
}

$query = "SELECT * FROM `user_activty` WHERE status ='Pending' ORDER BY timestamp DESC;";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $timestamp = new DateTime($row['timestamp']);
        $formatted_timestamp = $timestamp->format('d/m/Y, h:i A');
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["file_code"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["reason"]) . "</td>";
        echo "<td>" . $formatted_timestamp . "</td>";
        echo "<td>" . htmlspecialchars($row["status"]) . "</td>";

        if ($row["status"] == "Pending") {
            echo "<td>
                    <form method='POST' style='display:inline-block;'>
                        <input type='hidden' name='id' value='" . htmlspecialchars($row["id"]) . "'>
                        <input type='hidden' name='file_id' value='" . htmlspecialchars($row["file_id"]) . "'>
                        <input type='hidden' name='file_code' value='" . htmlspecialchars($row["file_code"]) . "'>
                        <input type='hidden' name='reason' value='" . htmlspecialchars($row["reason"]) . "'>
                        <input type='hidden' name='status' value='" . htmlspecialchars($row["status"]) . "'>
                        <input type='hidden' name='timestamp' value='" . htmlspecialchars($row["timestamp"]) . "'>
                        <input type='hidden' name='name' value='" . htmlspecialchars($row["name"]) . "'>
                        <button type='submit' name='accept'>Accept</button>
                    </form>
                  </td>";
        } else {
            echo "<td></td>";
        }

        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No request/s found</td></tr>";
}

$conn->close();
?>
