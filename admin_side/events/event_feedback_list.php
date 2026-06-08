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

$event_id = intval($_GET['event_id']);

$sql = "
SELECT ef.rating, ef.comment, uc.email
FROM event_feedback ef
JOIN user_cred uc ON uc.id = ef.student_id
WHERE ef.event_id = ?
ORDER BY ef.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>


