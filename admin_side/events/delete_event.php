
<?php
session_start();
require '../../UHab/admin/inc/essentials.php';
header('Content-Type: application/json');

// Check if admin is logged in and has appropriate role
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true || (!isSuperAdmin() && !isEventManager())) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

require 'db_connect.php';

$event_id = $_POST['event_id'] ?? 0;

if (!$event_id) {
  echo json_encode(['status' => false, 'msg' => 'Invalid event id']);
  exit;
}

$stmt = $conn->prepare("DELETE FROM events WHERE event_id=?");
$stmt->bind_param("i", $event_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo json_encode(['status' => true]);
} else {
  echo json_encode(['status' => false, 'msg' => 'Event not found or already deleted']);
}

$stmt->close();
$conn->close();
?>
