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

$sql = "
SELECT 
    e.*,
    IFNULL(ROUND(AVG(ef.rating),1), '') AS avg_rating,
    COUNT(ef.id) AS comment_count
FROM events e
LEFT JOIN event_feedback ef ON ef.event_id = e.event_id
GROUP BY e.event_id
ORDER BY e.start DESC
";

$result = $conn->query($sql);
$events = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $events[] = [
            'id' => $row['event_id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'location' => $row['location'],
            'category' => $row['category'],
            'department' => $row['department'],
            'batch' => $row['batch'],
            'start' => date('Y-m-d', strtotime($row['start'])),
            'end_real' => date('Y-m-d', strtotime($row['end'])),
            'avg_rating' => $row['avg_rating'],
            'comment_count' => (int)$row['comment_count']  // Comment number
        ];
    }
}

echo json_encode($events);
?>
