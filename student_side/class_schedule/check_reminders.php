<?php
/**
 * Check Reminders and Create Notifications
 * 
 * This file checks for student reminders that have reached their reminder_time
 * and creates notifications in the schedule_notifications table
 */

// Only check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true || !isset($_SESSION['uId'])) {
    return;
}

// Include database connection if not already included
if (!isset($pdo)) {
    require_once '../../db/db.php';
}

$student_id = $_SESSION['uId'];

try {
    // Create schedule_notifications table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS schedule_notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        schedule_id INT,
        message TEXT NOT NULL,
        created_at DATETIME NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        reminder_id INT NULL,
        FOREIGN KEY (student_id) REFERENCES user_cred(id),
        FOREIGN KEY (schedule_id) REFERENCES class_schedule(id)
    )");
    
    // Add reminder_id column if it doesn't exist (for tracking which reminder triggered the notification)
    try {
        $pdo->exec("ALTER TABLE schedule_notifications ADD COLUMN reminder_id INT NULL");
    } catch(PDOException $e) {
        // Column might already exist, ignore error
    }
    
    // Get current date and time
    $current_datetime = date('Y-m-d H:i:s');
    
    // Find reminders for THIS student that have reached their reminder_time (within the last 5 minutes to avoid duplicates)
    // This allows for some flexibility in when the check runs
    $stmt = $pdo->prepare("
        SELECT 
            sr.id as reminder_id,
            sr.student_id,
            sr.schedule_id,
            sr.reminder_time,
            cs.course_name,
            cs.department,
            cs.schedule_date,
            cs.start_time,
            cs.end_time,
            cs.room
        FROM student_reminders sr
        JOIN class_schedule cs ON sr.schedule_id = cs.id
        WHERE sr.student_id = ?
        AND sr.reminder_time <= ?
        AND sr.reminder_time >= DATE_SUB(?, INTERVAL 5 MINUTE)
        AND NOT EXISTS (
            SELECT 1 FROM schedule_notifications 
            WHERE reminder_id = sr.id AND student_id = sr.student_id
        )
    ");
    
    $stmt->execute([$student_id, $current_datetime, $current_datetime]);
    $due_reminders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Create notifications for each due reminder
    foreach ($due_reminders as $reminder) {
        $message = "Reminder: You have a class scheduled - " . 
                   htmlspecialchars($reminder['course_name']) . 
                   " on " . date('F j, Y', strtotime($reminder['schedule_date'])) . 
                   " at " . date('g:i A', strtotime($reminder['start_time'])) . 
                   " in room " . htmlspecialchars($reminder['room']);
        
        $insert_stmt = $pdo->prepare("
            INSERT INTO schedule_notifications 
            (student_id, schedule_id, message, created_at, is_read, reminder_id) 
            VALUES (?, ?, ?, NOW(), 0, ?)
        ");
        
        $insert_stmt->execute([
            $reminder['student_id'],
            $reminder['schedule_id'],
            $message,
            $reminder['reminder_id']
        ]);
    }
    
} catch(PDOException $e) {
    error_log("Error checking reminders: " . $e->getMessage());
}
?>

