<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../../UHab/student/base.php');
    exit;
}

// Include database connection and common links
require_once '../../db/db.php';
require_once 'links.php';

// Get student ID from session
$student_id = $_SESSION['uId'] ?? null;

// If no student ID in session, redirect to login
if (!$student_id) {
    header('Location: ../../UHab/student/base.php');
    exit;
}

// Create notifications table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        type VARCHAR(50) NOT NULL,
        message TEXT NOT NULL,
        application_id INT,
        job_id INT,
        created_at DATETIME NOT NULL,
        is_read TINYINT(1) DEFAULT 0
    )");
} catch(PDOException $e) {
    // Table might already exist, continue
}

// Add updated_at column to applications table if it doesn't exist
try {
    $pdo->exec("ALTER TABLE applications ADD COLUMN IF NOT EXISTS updated_at DATETIME NULL");
} catch(PDOException $e) {
    // Column might already exist, continue
}

// Mark all unread notifications as read when viewing the page
try {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE student_id = ? AND is_read = 0");
    $stmt->execute([$student_id]);
} catch(PDOException $e) {
    // Ignore if update fails
}

// Fetch all notifications for the student
try {
    $stmt = $pdo->prepare("
        SELECT
            n.*,
            j.title as job_title,
            j.company_name,
            a.status as application_status,
            CASE
                WHEN n.type = 'status_update' AND a.updated_at IS NOT NULL THEN a.updated_at
                ELSE n.created_at
            END as notification_time
        FROM notifications n
        JOIN jobs j ON n.job_id = j.id
        LEFT JOIN applications a ON n.application_id = a.id
        WHERE n.student_id = ?
        ORDER BY notification_time DESC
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
    <title>Job Notifications</title>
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

        .notification-card.approved {
            border-left-color: #48bb78;
            background: linear-gradient(135deg, #f0fff4 0%, #ffffff 100%);
        }

        .notification-card.rejected {
            border-left-color: #f56565;
            background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
        }

        .notification-card.shortlisted {
            border-left-color: #d69e2e;
            background: linear-gradient(135deg, #fffaf0 0%, #ffffff 100%);
        }

        .notification-card.application {
            border-left-color: #3182ce;
            background: linear-gradient(135deg, #ebf8ff 0%, #ffffff 100%);
        }

        .notification-card.status_update {
            border-left-color: #805ad5;
            background: linear-gradient(135deg, #faf5ff 0%, #ffffff 100%);
        }

        .notification-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .notification-company {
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

        .status-approved {
            background-color: #c6f6d5;
            color: #22543d;
        }

        .status-rejected {
            background-color: #fed7d7;
            color: #742a2a;
        }

        .status-application {
            background-color: #e9f4ff;
            color: #1a4971;
        }

        .notification-card.application {
            border-left-color: #3182ce;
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
    </style>
</head>
<body>
    <?php include_job_navigation('notifications'); ?>

    <div class="notifications-container">
        <h2 style="margin-bottom: 20px; color: #2d3748; font-weight: 600;">Job Application Updates</h2>
        
        <?php if (empty($notifications)): ?>
            <div class="no-notifications">
                <h3>No notifications yet</h3>
                <p>When your job applications are reviewed, you'll see updates here.</p>
            </div>
        <?php else: ?>
            <?php foreach ($notifications as $notification): ?>
                <?php
                $card_class = 'notification-card ';
                if ($notification['type'] === 'application') {
                    $card_class .= 'application';
                } elseif ($notification['type'] === 'status_update') {
                    $card_class .= 'status_update';
                } else {
                    $card_class .= strtolower($notification['application_status'] ?? 'pending');
                }
                ?>
                <div class="<?php echo $card_class; ?>">
                    <div class="notification-title"><?php echo htmlspecialchars($notification['job_title']); ?></div>
                    <div class="notification-company"><?php echo htmlspecialchars($notification['company_name']); ?></div>

                    <?php if ($notification['type'] === 'application'): ?>
                        <span class="notification-status status-application">
                            📝 Application Submitted
                        </span>
                        <div class="notification-message">
                            <?php echo htmlspecialchars($notification['message']); ?>
                        </div>
                    <?php elseif ($notification['type'] === 'status_update'): ?>
                        <span class="notification-status status-<?php echo strtolower($notification['application_status'] ?? 'pending'); ?>">
                            <?php
                            $status = $notification['application_status'] ?? 'Pending';
                            $icon = '';
                            switch(strtolower($status)) {
                                case 'approved':
                                    $icon = '✅';
                                    break;
                                case 'rejected':
                                    $icon = '❌';
                                    break;
                                case 'shortlisted':
                                    $icon = '⭐';
                                    break;
                                case 'hired':
                                    $icon = '🎉';
                                    break;
                                default:
                                    $icon = '⏳';
                            }
                            echo $icon . ' ' . $status;
                            ?>
                        </span>
                        <div class="notification-message">
                            <?php echo htmlspecialchars($notification['message']); ?>
                        </div>
                    <?php else: ?>
                        <span class="notification-status status-<?php echo strtolower($notification['application_status'] ?? 'pending'); ?>">
                            <?php echo $notification['application_status'] ?? 'Pending'; ?>
                        </span>
                    <?php endif; ?>

                    <div class="notification-time">
                        <?php echo date('F j, Y g:i A', strtotime($notification['notification_time'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>