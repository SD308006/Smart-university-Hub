<?php
header('Content-Type: application/json');
require 'db_connect.php';

$event_id = $_POST['event_id'] ?? 0;
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$location = $_POST['location'] ?? '';
$category = $_POST['category'] ?? 'other';
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';

if (!$event_id || !$title || !$start || !$end) {
  echo json_encode(['status' => false, 'msg' => 'Missing required fields']);
  exit;
}

$stmt = $conn->prepare("UPDATE events SET title=?, description=?, location=?, category=?, start=?, end=? WHERE event_id=?");
$stmt->bind_param("ssssssi", $title, $description, $location, $category, $start, $end, $event_id);

if ($stmt->execute()) {
  echo json_encode(['status' => true]);
} else {
  echo json_encode(['status' => false, 'msg' => 'Failed to update event']);
}
$stmt->close();
$conn->close();
