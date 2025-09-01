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
if (!isset($input['schedule_id']) || !is_numeric($input['schedule_id']) || !isset($input['reminder_time'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$schedule_id = intval($input['schedule_id']);
$reminder_time = $input['reminder_time'];
$student_id = $_SESSION['uId'];

try {
    // Create student_reminders table if it doesn't exist
    $createTableSql = "CREATE TABLE IF NOT EXISTS student_reminders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        schedule_id INT NOT NULL,
        reminder_time DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES user_cred(id),
        FOREIGN KEY (schedule_id) REFERENCES class_schedule(id)
    )";
    $pdo->exec($createTableSql);
    
    // Check if the schedule exists
    $stmt = $pdo->prepare("SELECT * FROM class_schedule WHERE id = ?");
    $stmt->execute([$schedule_id]);
    $schedule = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$schedule) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Schedule not found']);
        exit;
    }
    
    // Check if a reminder already exists for this student and schedule
    $stmt = $pdo->prepare("SELECT id FROM student_reminders WHERE student_id = ? AND schedule_id = ?");
    $stmt->execute([$student_id, $schedule_id]);
    
    if ($stmt->fetch()) {
        // Update existing reminder
        $stmt = $pdo->prepare("UPDATE student_reminders SET reminder_time = ?, created_at = NOW() WHERE student_id = ? AND schedule_id = ?");
        $result = $stmt->execute([$reminder_time, $student_id, $schedule_id]);
    } else {
        // Create new reminder
        $stmt = $pdo->prepare("INSERT INTO student_reminders (student_id, schedule_id, reminder_time, created_at) VALUES (?, ?, ?, NOW())");
        $result = $stmt->execute([$student_id, $schedule_id, $reminder_time]);
    }
    
    if ($result) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Reminder set successfully']);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Failed to set reminder']);
    }
} catch(PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>