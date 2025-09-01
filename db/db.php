<?php
// Database configuration
$host = 'localhost';
$dbname = 'university_hub';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Helper functions
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function format_date($date) {
    return date('F j, Y', strtotime($date));
}

function get_status_badge($status) {
    $badges = [
        'Pending' => '<span class="badge badge-warning">Pending</span>',
        'Approved' => '<span class="badge badge-success">Approved</span>',
        'Rejected' => '<span class="badge badge-danger">Rejected</span>'
    ];
    return $badges[$status] ?? '<span class="badge badge-secondary">Unknown</span>';
}

// Function to get unread notifications for a student
function get_unread_notifications($student_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM notifications 
            WHERE student_id = ? AND is_read = 0 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        return [];
    }
}

// Function to mark notification as read
function mark_notification_read($notification_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
        $stmt->execute([$notification_id]);
        return true;
    } catch(PDOException $e) {
        return false;
    }
}
?> 