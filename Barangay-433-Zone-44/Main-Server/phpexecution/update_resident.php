<?php
require_once('uniretrieve.php'); // Your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $last_name = $_POST['last_name'];
    $first_name = $_POST['first_name'];
    $mid_name = $_POST['mid_name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];
    $city = $_POST['city'];

    $sql = "UPDATE user SET 
        last_name = ?, first_name = ?, mid_name = ?, contact = ?, email = ?, 
        birthdate = ?, age = ?, sex = ?, address = ?, city = ?
        WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssi", 
        $last_name, $first_name, $mid_name, $contact, $email, 
        $birthdate, $age, $sex, $address, $city, $id);

    if ($stmt->execute()) {
        echo "Successfully updated.";
    } else {
        echo "Failed to update record.";
    }

    $stmt->close();
    $conn->close();
}
?>
