<?php
header('Content-Type: application/json');
require 'db_connect.php';

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$location = $_POST['location'] ?? '';
$category = $_POST['category'] ?? 'other';
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';

if (!$title || !$start || !$end) {
  echo json_encode(['status' => false, 'msg' => 'Missing required fields']);
  exit;
}

$stmt = $conn->prepare("INSERT INTO events (title, description, location, category, start, end) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $title, $description, $location, $category, $start, $end);

if ($stmt->execute()) {
  echo json_encode(['status' => true]);
} else {
  echo json_encode(['status' => false, 'msg' => 'Failed to save event']);
}
$stmt->close();
$conn->close();
