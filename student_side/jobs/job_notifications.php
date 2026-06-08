<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

// Include database connection and common links
require_once '../../db/db.php';
require_once 'links.php';

// Get student ID from session
$student_id = $_SESSION['uId'] ?? null;

// If no student ID in session, redirect to login
if (!$student_id) {
    header('Location: ../student/base.php');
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
    <link rel="stylesheet" href="saas-design-system.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Notifications Page Styles - SaaS Design */
        .notifications-list {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: var(--space-4);
        }

        .notification-card {
            background: var(--color-white);
            border-radius: var(--radius-xl);
            padding: var(--space-6);
            border: 1px solid var(--color-gray-200);
            border-left-width: 4px;
            box-shadow: var(--shadow-base);
            transition: all var(--transition-base);
            display: flex;
            flex-direction: column;
            gap: var(--space-3);
        }

        .notification-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* Status-based border colors */
        .notification-card.approved {
            border-left-color: var(--color-success);
            background: linear-gradient(135deg, var(--color-success-light) 0%, var(--color-white) 100%);
        }

        .notification-card.rejected {
            border-left-color: var(--color-error);
            background: linear-gradient(135deg, var(--color-error-light) 0%, var(--color-white) 100%);
        }

        .notification-card.shortlisted {
            border-left-color: var(--color-warning);
            background: linear-gradient(135deg, var(--color-warning-light) 0%, var(--color-white) 100%);
        }

        .notification-card.application {
            border-left-color: var(--color-info);
            background: linear-gradient(135deg, var(--color-info-light) 0%, var(--color-white) 100%);
        }

        .notification-card.status_update {
            border-left-color: var(--color-primary);
            background: linear-gradient(135deg, var(--color-primary-light) 0%, var(--color-white) 100%);
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: var(--space-3);
        }

        .notification-title {
            font-size: var(--font-size-lg);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-1);
        }

        .notification-company {
            color: var(--color-gray-600);
            font-size: var(--font-size-sm);
            font-weight: var(--font-weight-medium);
        }

        .notification-message {
            color: var(--color-gray-700);
            font-size: var(--font-size-sm);
            line-height: var(--line-height-relaxed);
        }

        .notification-time {
            font-size: var(--font-size-xs);
            color: var(--color-gray-500);
            padding: var(--space-2) var(--space-3);
            background: var(--color-gray-50);
            border-radius: var(--radius-md);
            display: inline-block;
        }

        /* Empty State */
        .no-notifications {
            text-align: center;
            padding: var(--space-16) var(--space-6);
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-lg);
        }
        
        .no-notifications h3 {
            font-size: var(--font-size-2xl);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-2);
        }
        
        .no-notifications p {
            color: var(--color-gray-600);
        }
    </style>
    <link rel="stylesheet" href="../student/style.css">
</head>
<body>
<?php require('../student/header.php'); ?>
    <?php include_job_navigation('notifications'); ?>

    <!-- Page Header -->
    <div class="saas-page-header">
        <div class="saas-container">
            <div class="saas-page-header-content">
                <div class="saas-page-header-text">
                    <h1 class="saas-page-header-title">Notifications</h1>
                    <p class="saas-page-header-subtitle">Stay updated on your job application status and important updates</p>
                </div>
            </div>
        </div>
    </div>

    <div class="saas-container">
        
        <?php if (empty($notifications)): ?>
            <div class="no-notifications">
                <h3>No notifications yet</h3>
                <p>When your job applications are reviewed, you'll see updates here.</p>
            </div>
        <?php else: ?>
            <div class="notifications-list">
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
                    
                    // Get status badge
                    $status = $notification['application_status'] ?? 'Pending';
                    $badge_class = 'saas-badge ';
                    $icon = '';
                    switch(strtolower($status)) {
                        case 'approved':
                            $badge_class .= 'saas-badge-success';
                            $icon = '✓';
                            break;
                        case 'rejected':
                            $badge_class .= 'saas-badge-error';
                            $icon = '✕';
                            break;
                        case 'shortlisted':
                            $badge_class .= 'saas-badge-warning';
                            $icon = '⭐';
                            break;
                        case 'hired':
                            $badge_class .= 'saas-badge-success';
                            $icon = '🎉';
                            break;
                        default:
                            $badge_class .= 'saas-badge-gray';
                            $icon = '⏳';
                    }
                    ?>
                    <div class="<?php echo $card_class; ?>">
                        <div class="notification-header">
                            <div>
                                <div class="notification-title"><?php echo htmlspecialchars($notification['job_title']); ?></div>
                                <div class="notification-company"><?php echo htmlspecialchars($notification['company_name']); ?></div>
                            </div>
                            
                            <?php if ($notification['type'] === 'application'): ?>
                                <span class="saas-badge saas-badge-info">
                                    📝 Submitted
                                </span>
                            <?php else: ?>
                                <span class="<?php echo $badge_class; ?>">
                                    <?php echo $icon . ' ' . $status; ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="notification-message">
                            <?php echo htmlspecialchars($notification['message']); ?>
                        </div>

                        <div class="notification-time">
                            <?php echo date('F j, Y g:i A', strtotime($notification['notification_time'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>