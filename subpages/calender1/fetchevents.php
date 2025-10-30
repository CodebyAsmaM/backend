<?php
include '../dbconnection.php';

$sql = "SELECT id, deadlinetitle, startdate, enddate FROM deadlines";
$result = $mysqli->query($sql);

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = [
        'id' => $row['id'],
        'title' => $row['deadlinetitle'], // Correct key for FullCalendar
        'start' => $row['startdate'], // Correct key for FullCalendar
        'end' => $row['enddate'] // Correct key for FullCalendar
    ];
}

$mysqli->close();

echo json_encode($events);
?>



