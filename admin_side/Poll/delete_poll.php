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

if (!$input || !isset($input['poll_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$poll_id = intval($input['poll_id']);

$host = "localhost";
$user = "root";
$pass = "";
$db = "university_hub";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection error']);
    exit;
}

// Delete poll, cascade deletes poll_options because of foreign key
$stmt = $conn->prepare("DELETE FROM polls WHERE poll_id = ?");
$stmt->bind_param("i", $poll_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
