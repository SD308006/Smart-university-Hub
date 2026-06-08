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

$allowedCategories = ['holiday','contest','cultural_and_social','academic','other'];
$allowedDepartments = ['all','CSE','LLB','BBA','ENG'];

$event_id = $_POST['event_id'] ?? 0;
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$location = $_POST['location'] ?? '';
$category = $_POST['category'] ?? 'other';
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';
$department = $_POST['department'] ?? 'all';
$batch = strtoupper(trim($_POST['batch'] ?? 'ALL')); // NORMALIZE

if (!$event_id || !$title || !$start || !$end) {
  echo json_encode(['status' => false, 'msg' => 'Missing required fields']);
  exit;
}

// VALIDATION
if (!in_array($category, $allowedCategories)) {
    echo json_encode(['status'=>false,'msg'=>'Invalid category']);
    exit;
}

if (!in_array($department, $allowedDepartments)) {
    echo json_encode(['status'=>false,'msg'=>'Invalid department']);
    exit;
}

if (strtotime($start) < strtotime(date('Y-m-d'))) {
    echo json_encode(['status'=>false,'msg'=>'Past date not allowed']);
    exit;
}

if (strtotime($end) < strtotime($start)) {
    echo json_encode(['status'=>false,'msg'=>'End date invalid']);
    exit;
}

if ($batch !== 'ALL') {
    if (!preg_match('/^\d{4}$/', $batch) || $batch < 2000 || $batch > date('Y')) {
        echo json_encode(['status' => false, 'msg' => 'Invalid batch']);
        exit;
    }
}

// UPDATE DB
$stmt = $conn->prepare("
UPDATE events 
SET title=?, description=?, location=?, category=?, department=?, batch=?, start=?, end=? 
WHERE event_id=?
");

$stmt->bind_param(
  "ssssssssi",
  $title,
  $description,
  $location,
  $category,
  $department,
  $batch,
  $start,
  $end,
  $event_id
);

if ($stmt->execute()) {
  echo json_encode(['status' => true]);
} else {
  echo json_encode(['status' => false, 'msg' => 'Failed to update event']);
}

$stmt->close();
$conn->close();
?>
