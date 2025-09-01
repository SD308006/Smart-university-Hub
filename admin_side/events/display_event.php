<?php
header('Content-Type: application/json');
require 'db_connect.php';  

$sql = "SELECT * FROM events ORDER BY start";
$result = $conn->query($sql);

$events = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $events[] = [
            'id' => $row['event_id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'location' => $row['location'],
            'category' => $row['category'],
            'start' => $row['start'],
            'end' => $row['end']
        ];
    }
}

echo json_encode($events);
?>
