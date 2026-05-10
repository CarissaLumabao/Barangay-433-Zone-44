<?php
require_once('phpexecution/uniretrieve.php');

$officials = [];
$query = "SELECT name, position FROM officials";
$result = $conn->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $officials[] = $row;
    }
    echo json_encode($officials);
} else {
    echo json_encode([]);
}
?>
