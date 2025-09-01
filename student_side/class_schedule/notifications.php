<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../../UHab/student/base.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';
require_once 'links.php';

$student_id = $_SESSION['uId'];

// Create schedule_notifications table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS schedule_notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        schedule_id INT,
        message TEXT NOT NULL,
        created_at DATETIME NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        FOREIGN KEY (student_id) REFERENCES user_cred(id),
        FOREIGN KEY (schedule_id) REFERENCES class_schedule(id)
    )");
} catch(PDOException $e) {
    // Table might already exist, continue
}

// Fetch all notifications for the student
try {
    $stmt = $pdo->prepare("
        SELECT 
            sn.*,
            cs.course_name,
            cs.department,
            cs.schedule_date,
            cs.start_time,
            cs.end_time,
            cs.room
        FROM schedule_notifications sn
        LEFT JOIN class_schedule cs ON sn.schedule_id = cs.id
        WHERE sn.student_id = ?
        ORDER BY sn.created_at DESC
    ");
    $stmt->execute([$student_id]);
    $notifications = $stmt->fetchAll();
} catch(PDOException $e) {
    $error_message = "Error fetching notifications: " . $e->getMessage();
    $notifications = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Notifications</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .notifications-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
        }

        .notification-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #4a5568;
            transition: transform 0.2s ease;
        }

        .notification-card:hover {
            transform: translateY(-2px);
        }

        .notification-card.new {
            border-left-color: #3182ce;
            background-color: #ebf8ff;
        }

        .notification-card.updated {
            border-left-color: #d69e2e;
        }

        .notification-card.deleted {
            border-left-color: #e53e3e;
        }

        .notification-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .notification-course {
            color: #4a5568;
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .notification-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-new {
            background-color: #bee3f8;
            color: #1a4971;
        }

        .status-updated {
            background-color: #faf089;
            color: #744210;
        }

        .status-deleted {
            background-color: #fed7d7;
            color: #742a2a;
        }

        .notification-message {
            margin: 10px 0;
            color: #4a5568;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .notification-time {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 8px;
        }

        .no-notifications {
            text-align: center;
            padding: 40px;
            color: #718096;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .mark-read-btn {
            background: #3182ce;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .mark-read-btn:hover {
            background: #2c5282;
        }
    </style>
</head>
<body>
    <?php include_student_schedule_navigation('notifications'); ?>

    <div class="notifications-container">
        <h2 style="margin-bottom: 20px; color: #2d3748; font-weight: 600;">Class Schedule Updates</h2>
        
        <?php if (empty($notifications)): ?>
            <div class="no-notifications">
                <h3>No notifications yet</h3>
                <p>When class schedules are added, updated, or deleted, you'll see notifications here.</p>
            </div>
        <?php else: ?>
            <?php foreach ($notifications as $notification): ?>
                <div class="notification-card <?php echo $notification['is_read'] ? '' : 'new'; ?>">
                    <div class="notification-title">
                        <?php echo $notification['course_name'] ? htmlspecialchars($notification['course_name']) : 'Schedule Update'; ?>
                    </div>
                    <div class="notification-course">
                        <?php if ($notification['department']): ?>
                            <?php echo htmlspecialchars($notification['department']); ?> Department
                        <?php endif; ?>
                    </div>
                    
                    <span class="notification-status status-<?php 
                        if (strpos($notification['message'], 'created') !== false) {
                            echo 'new';
                        } elseif (strpos($notification['message'], 'updated') !== false) {
                            echo 'updated';
                        } elseif (strpos($notification['message'], 'deleted') !== false) {
                            echo 'deleted';
                        } else {
                            echo 'new';
                        }
                    ?>">
                        <?php 
                        if (strpos($notification['message'], 'created') !== false) {
                            echo 'New Schedule';
                        } elseif (strpos($notification['message'], 'updated') !== false) {
                            echo 'Updated';
                        } elseif (strpos($notification['message'], 'deleted') !== false) {
                            echo 'Deleted';
                        } else {
                            echo 'Notification';
                        }
                        ?>
                    </span>
                    
                    <div class="notification-message">
                        <?php echo htmlspecialchars($notification['message']); ?>
                    </div>
                    
                    <?php if ($notification['schedule_date'] && $notification['start_time']): ?>
                        <div class="notification-message">
                            <strong>Date:</strong> <?php echo date('F j, Y', strtotime($notification['schedule_date'])); ?> | 
                            <strong>Time:</strong> <?php echo date('g:i A', strtotime($notification['start_time'])); ?> - 
                            <?php echo date('g:i A', strtotime($notification['end_time'])); ?> | 
                            <strong>Room:</strong> <?php echo htmlspecialchars($notification['room']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="notification-time">
                        <?php echo date('F j, Y g:i A', strtotime($notification['created_at'])); ?>
                    </div>
                    
                    <?php if (!$notification['is_read']): ?>
                        <button class="mark-read-btn" onclick="markAsRead(<?php echo $notification['id']; ?>)">
                            Mark as Read
                        </button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script>
        function markAsRead(notificationId) {
            // In a real implementation, you would make an AJAX call to mark the notification as read
            // For now, we'll just reload the page to show the updated status
            window.location.href = 'notifications.php?mark_read=' + notificationId;
        }

        // If mark_read parameter is present, mark the notification as read
        const urlParams = new URLSearchParams(window.location.search);
        const markReadId = urlParams.get('mark_read');
        if (markReadId) {
            fetch('mark_notification_read.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({notification_id: markReadId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload the page without the mark_read parameter
                    window.location.href = 'notifications.php';
                }
            });
        }
    </script>
</body>
</html>