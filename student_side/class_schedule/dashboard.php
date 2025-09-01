<?php

session_start();

// Include required files
require_once '../../db/db.php';
require_once 'links.php';

/**
 * Class Schedule Dashboard Controller
 *
 * Handles all business logic for the student dashboard
 */
class ScheduleDashboardController {
    private $pdo;
    private $student_id;
    private $errors = [];

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->validateSession();
        $this->student_id = $_SESSION['uId'];
    }

    /**
     * Validate user session and redirect if invalid
     */
    private function validateSession() {
        if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
            header('Location: ../../UHab/student/base.php');
            exit;
        }
    }

    /**
     * Get dashboard statistics with error handling
     */
    public function getDashboardStats() {
        $stats = [
            'total_schedules' => 0,
            'upcoming_schedules' => 0,
            'unread_notifications' => 0,
            'active_reminders' => 0
        ];

        try {
            // Get total schedules
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM class_schedule");
            $stats['total_schedules'] = $stmt->fetchColumn();

            // Get upcoming schedules
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM class_schedule WHERE schedule_date >= CURDATE()");
            $stats['upcoming_schedules'] = $stmt->fetchColumn();

            // Get unread notifications
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM schedule_notifications WHERE student_id = ? AND is_read = 0");
            $stmt->execute([$this->student_id]);
            $stats['unread_notifications'] = $stmt->fetchColumn();

            // Get active reminders
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM student_reminders WHERE student_id = ?");
            $stmt->execute([$this->student_id]);
            $stats['active_reminders'] = $stmt->fetchColumn();

        } catch (PDOException $e) {
            $this->errors[] = "Database error: " . $e->getMessage();
            error_log("Dashboard stats error: " . $e->getMessage());
        }

        return $stats;
    }

    /**
     * Get any errors that occurred
     */
    public function getErrors() {
        return $this->errors;
    }

    /**
     * Check if there are any errors
     */
    public function hasErrors() {
        return !empty($this->errors);
    }
}

// Initialize controller and get data
try {
    $dashboard = new ScheduleDashboardController($pdo);
    $stats = $dashboard->getDashboardStats();

    // Handle errors gracefully
    if ($dashboard->hasErrors()) {
        $error_message = "Some dashboard features may not be available due to technical issues.";
        error_log("Dashboard errors: " . implode(", ", $dashboard->getErrors()));
    }
} catch (Exception $e) {
    $stats = [
        'total_schedules' => 0,
        'upcoming_schedules' => 0,
        'unread_notifications' => 0,
        'active_reminders' => 0
    ];
    $error_message = "Dashboard is temporarily unavailable. Please try again later.";
    error_log("Dashboard initialization error: " . $e->getMessage());
}

// CSRF token generation for security
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Class Schedule Dashboard</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Dashboard-specific styles -->
    <style>
        /* Dashboard container and layout */
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .dashboard-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .dashboard-header p {
            margin: 10px 0 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Feature grid layout */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: block;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #2d3748;
        }

        .feature-description {
            color: #718096;
            line-height: 1.6;
        }

        /* Statistics section */
        .stats-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f6f5ff 0%, #ebf4ff 100%);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #4c51bf;
            margin: 10px 0;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #718096;
            font-weight: 500;
        }

        /* Error message styling */
        .error-message {
            background: #fed7d7;
            color: #c53030;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #e53e3e;
        }

        /* Notification popup styles */
        .notification-popup {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 350px;
            z-index: 1000;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }

        .notification-content {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-left: 5px solid #3182ce;
        }

        .notification-content.new {
            border-left-color: #3182ce;
        }

        .notification-content.updated {
            border-left-color: #d69e2e;
        }

        .notification-content.deleted {
            border-left-color: #e53e3e;
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .notification-header h3 {
            margin: 0;
            font-size: 1.2rem;
            color: #2d3748;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #718096;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-body p {
            margin: 8px 0;
            color: #4a5568;
            font-size: 0.95rem;
        }

        .notification-footer {
            margin-top: 15px;
            text-align: right;
        }

        .notification-footer button {
            background: #3182ce;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s ease;
        }

        .notification-footer button:hover {
            background: #2c5282;
        }

        /* Loading states */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 15px;
            }

            .dashboard-header {
                padding: 20px;
            }

            .dashboard-header h1 {
                font-size: 2rem;
            }

            .feature-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include_student_schedule_navigation('dashboard'); ?>

        <!-- Error message display -->
        <?php if (isset($error_message)): ?>
            <div class="error-message">
                <strong>Notice:</strong> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-header">
            <h1>Class Schedule Dashboard</h1>
            <p>Stay on top of your classes with schedules, calendars, and timely notifications.</p>
        </div>

        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo htmlspecialchars($stats['total_schedules']); ?></div>
                    <div class="stat-label">Total Schedules</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo htmlspecialchars($stats['upcoming_schedules']); ?></div>
                    <div class="stat-label">Upcoming Schedules</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo htmlspecialchars($stats['unread_notifications']); ?></div>
                    <div class="stat-label">Unread Notifications</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo htmlspecialchars($stats['active_reminders']); ?></div>
                    <div class="stat-label">Active Reminders</div>
                </div>
            </div>
        </div>

        <div class="feature-grid">
            <a href="view_schedule.php" class="feature-card" style="border:2px solid #805ad5;">
                <span class="feature-icon">📅</span>
                <div class="feature-title">Browse Schedules</div>
                <div class="feature-description">View and filter your upcoming class schedules with detailed information.</div>
            </a>
            <a href="calendar_view.php" class="feature-card" style="border:2px solid #38a169;">
                <span class="feature-icon">🗓️</span>
                <div class="feature-title">Calendar View</div>
                <div class="feature-description">Visualize your class schedules in an interactive calendar format.</div>
            </a>
            <a href="notifications.php" class="feature-card" style="border:2px solid #d69e2e;">
                <span class="feature-icon">🔔</span>
                <div class="feature-title">Notifications</div>
                <div class="feature-description">Stay updated with notifications for schedule changes and updates.</div>
            </a>
        </div>
    </div>

    <!-- JavaScript with error handling and security -->
    <script>
        'use strict';

        // CSRF token for secure requests
        const csrfToken = '<?php echo $csrf_token; ?>';

        /**
         * Check for new notifications with error handling
         */
        function checkNotifications() {
            fetch('./notifications.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-Token': csrfToken
                },
                body: 'action=get_notifications'
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(notifications => {
                if (notifications && notifications.length > 0) {
                    showNotificationPopup(notifications[0]);
                }
            })
            .catch(error => {
                console.error('Error checking notifications:', error);
                // Could implement user-friendly error display here
            });
        }

        /**
         * Display notification popup with proper sanitization
         */
        function showNotificationPopup(notification) {
            if (!notification) return;

            // Determine notification type and styling
            const statusClass = notification.message && notification.message.includes('created') ? 'new' :
                              notification.message && notification.message.includes('updated') ? 'updated' :
                              notification.message && notification.message.includes('deleted') ? 'deleted' : 'new';

            const statusText = notification.message && notification.message.includes('created') ? 'New Schedule' :
                             notification.message && notification.message.includes('updated') ? 'Updated' :
                             notification.message && notification.message.includes('deleted') ? 'Deleted' : 'Notification';

            // Sanitize notification data
            const courseName = escapeHtml(notification.course_name || 'N/A');
            const department = escapeHtml(notification.department || 'N/A');
            const message = escapeHtml(notification.message || '');

            const popup = document.createElement('div');
            popup.className = 'notification-popup';
            popup.innerHTML = `
                <div class="notification-content ${statusClass}">
                    <div class="notification-header">
                        <h3>${escapeHtml(statusText)}</h3>
                        <button class="close-btn" onclick="this.closest('.notification-popup').remove()" aria-label="Close notification">×</button>
                    </div>
                    <div class="notification-body">
                        <p><strong>Class:</strong> ${courseName}</p>
                        <p><strong>Department:</strong> ${department}</p>
                        <p><strong>Status:</strong> ${escapeHtml(statusText)}</p>
                        <p>${message}</p>
                    </div>
                    <div class="notification-footer">
                        <button onclick="markNotificationRead(${notification.id || 0})">Mark as Read</button>
                    </div>
                </div>
            `;

            document.body.appendChild(popup);

            // Auto-remove after 10 seconds
            setTimeout(() => {
                if (popup.parentElement) {
                    popup.remove();
                }
            }, 10000);
        }

        /**
         * Mark notification as read with error handling
         */
        function markNotificationRead(notificationId) {
            if (!notificationId || notificationId <= 0) {
                console.error('Invalid notification ID');
                return;
            }

            fetch('mark_notification_read.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify({
                    notification_id: notificationId,
                    csrf_token: csrfToken
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(result => {
                if (result && result.success) {
                    const popup = document.querySelector('.notification-popup');
                    if (popup) {
                        popup.remove();
                    }
                } else {
                    console.error('Failed to mark notification as read');
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }

        /**
         * Escape HTML to prevent XSS attacks
         */
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        /**
         * Initialize dashboard when DOM is ready
         */
        document.addEventListener('DOMContentLoaded', function() {
            // Initial check
            checkNotifications();

            // Set up periodic checks (every 30 seconds)
            setInterval(checkNotifications, 30000);

            // Add loading states for better UX
            const featureCards = document.querySelectorAll('.feature-card');
            featureCards.forEach(card => {
                card.addEventListener('click', function() {
                    this.classList.add('loading');
                });
            });
        });

        // Handle page visibility changes to optimize polling
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                // Pause polling when page is not visible
                if (window.notificationInterval) {
                    clearInterval(window.notificationInterval);
                }
            } else {
                // Resume polling when page becomes visible
                window.notificationInterval = setInterval(checkNotifications, 30000);
            }
        });
    </script>
</body>
</html>