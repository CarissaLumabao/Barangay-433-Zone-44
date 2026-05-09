<?php
include 'db_connection.php';

$query = "SELECT ID as id, last_name, first_name, mid_name, contact, email, birthdate, age, sex, address, city FROM user";
$result = mysqli_query($conn, $query);

while ($row = $result->fetch_assoc()) {
    echo "<tr data-id='{$row['id']}'>";
    echo "<td>{$row['id']}</td>";
    echo "<td contenteditable='false'>{$row['last_name']}</td>";
    echo "<td contenteditable='false'>{$row['first_name']}</td>";
    echo "<td contenteditable='false'>{$row['mid_name']}</td>";
    echo "<td contenteditable='false'>{$row['contact']}</td>";
    echo "<td contenteditable='false'>{$row['email']}</td>";
    echo "<td contenteditable='false'>{$row['birthdate']}</td>";
    echo "<td contenteditable='false'>{$row['age']}</td>";
    echo "<td contenteditable='false'>{$row['sex']}</td>";
    echo "<td contenteditable='false'>{$row['address']}</td>";
    echo "<td contenteditable='false'>{$row['city']}</td>";
    echo "<td style='display: flex; justify-content: center; gap: 6px;'>
        <button class='editBtn'>Edit</button>
        <button class='saveBtn' style='display:none;'>Save</button>
      </td>";

    echo "</tr>";
}


mysqli_close($conn);
?>
<style>
  .editBtn,
  .saveBtn {
    background-color: var(--secondary-green);
    color: white;
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    margin-right: 5px;
    transition: background-color 0.3s ease;
  }

  .editBtn:hover,
  .saveBtn:hover {
    background-color: #038c5a;
  }

  
</style>

