<?php
require('../../admin_side/events/db_connect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Login check
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$student_id = $_SESSION['student_id'];

// Read JSON body
$data = json_decode(file_get_contents('php://input'), true);

$event_id = $data['event_id'] ?? 0;
$rating   = $data['rating'] ?? null;   // ⭐ can be NULL
$comment  = $data['comment'] ?? '';

// event_id must exist
if ($event_id == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid event']);
    exit;
}


// Prevent duplicate feedback
$check = $conn->prepare(
    "SELECT id FROM event_feedback WHERE event_id=? AND student_id=?"
);
$check->bind_param("ii", $event_id, $student_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'You already submitted feedback']);
    exit;
}

// Insert (rating may be NULL)
$stmt = $conn->prepare(
    "INSERT INTO event_feedback (event_id, student_id, rating, comment)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("iiis", $event_id, $student_id, $rating, $comment);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}
?>
