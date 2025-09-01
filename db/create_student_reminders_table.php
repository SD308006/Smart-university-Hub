<?php
require_once 'db.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS student_reminders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        schedule_id INT NOT NULL,
        reminder_time DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES user_cred(id),
        FOREIGN KEY (schedule_id) REFERENCES class_schedule(id)
    )";
    
    $pdo->exec($sql);
    echo "Table student_reminders created successfully";
} catch(PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>