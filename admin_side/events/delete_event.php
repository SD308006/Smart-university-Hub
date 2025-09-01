<?php
header('Content-Type: application/json');
require 'db_connect.php';

$event_id = $_POST['event_id'] ?? 0;
if (!$event_id) {
  echo json_encode(['status' => false, 'msg' => 'Invalid event id']);
  exit;
}

$stmt = $conn->prepare("DELETE FROM events WHERE event_id=?");
$stmt->bind_param("i", $event_id);

if ($stmt->execute()) {
  echo json_encode(['status' => true]);
} else {
  echo json_encode(['status' => false, 'msg' => 'Failed to delete event']);
}
$stmt->close();
$conn->close();
