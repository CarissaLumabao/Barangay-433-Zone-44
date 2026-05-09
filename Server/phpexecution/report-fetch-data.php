<?php
// Include your database connection file
require_once('db_connection.php');

// Query to fetch file activity data grouped by file_code and month
$sql = "SELECT file_code, COUNT(*) as count, MONTH(timestamp) as month FROM user_activty GROUP BY file_code, month";
$result = $conn->query($sql);

$data = [];
$fileCodeTotals = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        // Calculate the totals for each file_code
        if (!isset($fileCodeTotals[$row['file_code']])) {
            $fileCodeTotals[$row['file_code']] = 0;
        }
        $fileCodeTotals[$row['file_code']] += $row['count'];
    }
}

// Query to fetch sex distribution counts from the user table
$sqlSex = "SELECT sex, COUNT(*) as count FROM user GROUP BY sex";
$resultSex = $conn->query($sqlSex);

$sexData = [];

if ($resultSex->num_rows > 0) {
    while ($row = $resultSex->fetch_assoc()) {
        $sexData[] = $row;
    }
}

// Query to fetch age distribution counts grouped by age groups from 18 to 70 (non-overlapping)
$sqlAgeGroups = "
    SELECT 
        CASE 
            WHEN age BETWEEN 18 AND 21 THEN '18-21'
            WHEN age BETWEEN 22 AND 25 THEN '22-25'
            WHEN age BETWEEN 26 AND 30 THEN '26-30'
            WHEN age BETWEEN 31 AND 35 THEN '31-35'
            WHEN age BETWEEN 36 AND 40 THEN '36-40'
            WHEN age BETWEEN 41 AND 45 THEN '41-45'
            WHEN age BETWEEN 46 AND 55 THEN '46-55'
            WHEN age BETWEEN 56 AND 70 THEN '56-70'
            ELSE 'Other'
        END AS age_group,
        COUNT(*) as count
    FROM user
    WHERE age BETWEEN 18 AND 70
    GROUP BY age_group
";

$resultAge = $conn->query($sqlAgeGroups);

$ageGroupsData = [];

if ($resultAge->num_rows > 0) {
    while ($row = $resultAge->fetch_assoc()) {
        $ageGroupsData[] = $row;
    }
}

// Return combined JSON response
echo json_encode([
    'data' => $data,
    'totals' => $fileCodeTotals,
    'sex' => $sexData,
    'ageGroups' => $ageGroupsData // added age data here
]);
?>
