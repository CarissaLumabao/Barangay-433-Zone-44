<?php
include 'db_connection.php';

$query = "SELECT ID, last_name, first_name, mid_name, contact, email, birthdate, age, sex, address, city FROM user";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {

    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['ID']}</td>";
        echo "<td>{$row['last_name']}</td>";
        echo "<td>{$row['first_name']}</td>";
        echo "<td>{$row['mid_name']}</td>";
        echo "<td>{$row['contact']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['birthdate']}</td>";
        echo "<td>{$row['age']}</td>";
        echo "<td>{$row['sex']}</td>";
        echo "<td>{$row['address']}</td>";
        echo "<td>{$row['city']}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='11'>No data available</td></tr>";
}

// Close the database connection
mysqli_close($conn);
?>
