<?php
session_start();
require '../../UHab/admin/inc/essentials.php';
header('Content-Type: application/json');

// Check if admin is logged in and has appropriate role
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true || (!isSuperAdmin() && !isPollManager())) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['poll_id'], $input['start_date'], $input['end_date'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$poll_id = intval($input['poll_id']);
$start_date = $input['start_date'];
$end_date = $input['end_date'];

$host = "localhost";
$user = "root";
$pass = "";
$db = "university_hub";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection error']);
    exit;
}

// Validate date format (basic)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
    echo json_encode(['success' => false, 'message' => 'Invalid date format']);
    exit;
}

if ($start_date > $end_date) {
    echo json_encode(['success' => false, 'message' => 'Start date cannot be after end date']);
    exit;
}

// Update poll dates
$stmt = $conn->prepare("UPDATE polls SET start_date = ?, end_date = ? WHERE poll_id = ?");
$stmt->bind_param("ssi", $start_date, $end_date, $poll_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
