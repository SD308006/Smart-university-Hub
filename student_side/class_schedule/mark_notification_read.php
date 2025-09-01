<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Include database connection
require_once '../../db/db.php';

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get the JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['notification_id']) || !is_numeric($input['notification_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
    exit;
}

$notification_id = intval($input['notification_id']);
$student_id = $_SESSION['uId'];

try {
    // Update the notification to mark it as read
    $stmt = $pdo->prepare("UPDATE schedule_notifications SET is_read = 1 WHERE id = ? AND student_id = ?");
    $result = $stmt->execute([$notification_id, $student_id]);
    
    if ($stmt->rowCount() > 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Notification marked as read']);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Notification not found or not owned by user']);
    }
} catch(PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>