<?php

require_once('uniretrieve.php');
include 'db_connection.php';

// Get the data from the POST request
$id = $_POST['id'];
$file_code = $_POST['file_code'];
$reason = $_POST['reason'];
$address = strtoupper($_POST['address']);
$name = strtoupper($_POST['name']);
$birthdate = $_POST['birthdate'];
$file_id = $_POST['file_id'];

date_default_timezone_set('Asia/Manila');

// Get the current date and time in the desired format
$current_datetime = date('Y-m-d h:i:s');

// Update user_activity table
$update_query = "UPDATE user_activty SET status = 'Completed', `date_issued` = '$current_datetime', notified = 0 WHERE id = $id AND file_id = $file_id";

if ($conn->query($update_query) === TRUE) {
        
        $activity_message = "You've claimed your request for '$title', Succesfully.";
        $forwho = "user"; // Static value for forwho
        $activity_insert_query = "INSERT INTO activity_log (user_id, message, forwho, timestamp) VALUES (?, ?, ?, ?)";
        $activity_stmt = $conn->prepare($activity_insert_query);
        $activity_stmt->bind_param("isss", $id, $activity_message, $forwho, $current_datetime);
        $activity_stmt->execute();
        $activity_stmt->close();
        
        $activity_message = "User $name have claimed the request for '$title',  Succesfully.";
        $forwho = "admin"; // Static value for forwho
        $activity_insert_query = "INSERT INTO activity_log (user_id, message, forwho, timestamp) VALUES (?, ?, ?, ?)";
        $activity_stmt = $conn->prepare($activity_insert_query);
        $activity_stmt->bind_param("isss", $id, $activity_message, $forwho, $current_datetime);
        $activity_stmt->execute();
        $activity_stmt->close();
        
} else {
    // Error handling
    echo "Error updating user activity: " . $conn->error;
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/x-icon" href="server-css/pictures/Logo/brgylogo.svg">
    <title>CERTIFICATE OF INDIGENCY</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            font-size: 22px;
            text-align: center;
            margin-bottom:48px;
        }
        h2 {
            margin-top:0;
            font-size: 20px;
            text-align: center;
            margin-bottom:24px;
        }
        p, ol{
            font-size: 18px;
            text-align: justify;
            font-weight:500px;
        }
        .indent{
            text-indent: 48px;
        }
        .signature {
            margin-right:48px;
            float:right;
        }
        .insidesignature{
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
        }
        .signature p {
            margin:0;
            text-align: right;
            font-size:12px;
        }
        .signature strong {
            font-size:14px;
            font-weight:bold;
        }
        strong{
            font-size:19px;
            text-decoration: underline;
        }
        hr{
            border: 1px solid black;
            margin-bottom: 32px;
        }
        .letterhead{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .letterhead p{
            margin: 0;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .letterhead h2{
            margin: 0;
            margin-bottom: 4px;
            font-size: 14px;
        }
        section{
            margin:24px 48px;
            height:94vh;
        }
        section.certification {
            width: 8.27in;
            height: 11.69in;
            padding: 0.75in 0.5in;
            margin: 0 auto;
            box-sizing: border-box;
            position: relative;
        }
        h6{
            margin-top: 270px;
            font-size:8px;
            text-align:center;
        }

            #backButton {
    position: fixed;
    top: 20px;
    left: 20px;
    padding: 10px 16px;
    background-color: #f0f0f0;
    border: 1px solid #ccc;
    font-size: 14px;
    cursor: pointer;
    z-index: 9999;
}
@media print {
    #backButton {
        display: none !important;
    }
}

    </style>
</head>
<button onclick="goBack()" id="backButton">← Back</button>
<body>
    <section class="certification">
        <div class="letterhead">
            <h2>Republic of the Philippines</h2>
            <h2>BARANGAY 433 ZONE 44</h2>
            <p>Sampaloc Manila</p>
        </div>
        <hr>
        <h2>OFFICE OF THE PUNONG BARANGAY</h2>
        <h1>CERTIFICATE OF INDIGENCY</h1>
        <h3>TO WHOM IT MAY CONCERN:</h3>
        <p class="indent">This is to certify that <strong><?php echo htmlspecialchars($name); ?></strong>, <strong class="replace-age"></strong> YRS. OLD, is a bonafide resident of BARANGAY 433 ZONE 44, DISTRICT IV MANILA with postal address at <strong><?php echo htmlspecialchars($address); ?></strong>.</p>
        <p>This is to certify that <strong><?php echo htmlspecialchars($name); ?></strong> comes from an Indigent Family.</p>
        <p class="indent">It is further certified that the above named person is of good moral character and law-abiding citizen in the community. To certify further, that he/she has no derogatory and/or criminal records filed in this barangay.</p>
        <p class="indent">This certification is being issued upon the request of the bearer for: AS PER REQUIREMENTS AND/OR TO SUPPORT HIS/HER;</p>
        <p style="margin-top:40px;">Purpose: <strong><?php echo htmlspecialchars($reason); ?></strong></p>
        <p style="margin-top:40px;">IN WITNESS WHEREOF I have hereunto set my hand and affixed the Official Seal of this office. Done in Barangay 433 Zone 44, District IV, Manila this <strong class="replace-today-day"></strong> day of <strong class="replace-today-month"></strong>, <strong class="replace-today-year"></strong></p>
        <div class="signature">
            <div class="insidesignature">
                <p style="margin-top:90px;"><strong>JUDE TUCIONE L. GARCIA</strong></p>
                <p>Punong Barangay</p>
            </div>
        </div>
        <h6>NOT VALID WITHOUT THE OFFICIAL SEAL OF THE BARANGAY</h6>
    </section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const today = new Date();
        const day = today.getDate().toString().padStart(2, '0');
        const month = today.toLocaleString('default', { month: 'long' }).toUpperCase();
        const year = today.getFullYear();

        const dayWithSuffix = day + getOrdinalSuffix(parseInt(day));

        document.querySelectorAll('.replace-today-day').forEach(el => el.innerText = dayWithSuffix);
        document.querySelectorAll('.replace-today-month').forEach(el => el.innerText = month);
        document.querySelectorAll('.replace-today-year').forEach(el => el.innerText = year);
    });

            function goBack() {
        window.history.back(); // or redirect somewhere else if needed
        }
    function getOrdinalSuffix(day) {
        if (day > 3 && day < 21) return 'th';
        switch (day % 10) {
            case 1: return 'st';
            case 2: return 'nd';
            case 3: return 'rd';
            default: return 'th';
        }
    }
</script>
</body>
</html>