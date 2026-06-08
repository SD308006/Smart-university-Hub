
<?php
require('../../admin_side/events/db_connect.php');

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit;
}

$student_id = $_SESSION['student_id'];

$data = json_decode(file_get_contents('php://input'), true);
$event_id = $data['event_id'] ?? 0;

$stmt = $conn->prepare(
    "SELECT rating, comment FROM event_feedback 
     WHERE event_id=? AND student_id=?"
);
$stmt->bind_param("ii", $event_id, $student_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        'status' => 'success',
        'rating' => $row['rating'],
        'comment'=> $row['comment']
    ]);
} else {
    echo json_encode([
        'status' => 'success',
        'rating' => 0,
        'comment'=> ''
    ]);
}
?>
