<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once '../../db/db.php';

// Function to get unread schedule notification count
function get_unread_schedule_notification_count() {
    if (!isset($_SESSION['uId'])) {
        return 0;
    }

    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM schedule_notifications WHERE student_id = ? AND is_read = 0");
        $stmt->execute([$_SESSION['uId']]);
        $result = $stmt->fetch();
        return (int)$result['count'];
    } catch(PDOException $e) {
        return 0;
    }
}

// Common links for student class schedule section
$SCHEDULE_LINKS = [
    'DASHBOARD' => './dashboard.php',
    'ALL_SCHEDULES' => './view_schedule.php',
    'CALENDAR_VIEW' => './calendar_view.php',
    'NOTIFICATIONS' => './notifications.php',
    'STUDENT_HOME' => '../student/access.php'
];

// Common styling for navigation - Modern SaaS Style (matching jobs navbar)
$NAV_STYLE = '
<style>
    /* Modern SaaS Navigation Bar - Enhanced (same style as jobs) */
    .schedule-nav-bar {
        background: rgba(255, 255, 255, 0.95);
        border-bottom: 1px solid var(--color-gray-200, #E5E7EB);
        padding: var(--space-4, 1rem) 0;
        margin-bottom: var(--space-6, 1.5rem);
        box-shadow: var(--shadow-base, 0 1px 3px 0 rgba(0, 0, 0, 0.1));
        backdrop-filter: blur(10px);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .schedule-nav-content {
        max-width: var(--container-max-width, 1280px);
        margin: 0 auto;
        padding: 0 var(--space-6, 1.5rem);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: var(--space-6, 1.5rem);
    }

    .schedule-nav-links {
        display: flex;
        gap: var(--space-2, 0.5rem);
        align-items: center;
    }

    .schedule-nav-bar a {
        padding: var(--space-2, 0.5rem) var(--space-4, 1rem);
        font-size: var(--font-size-sm, 0.875rem);
        font-weight: var(--font-weight-medium, 500);
        color: var(--color-gray-700, #374151);
        text-decoration: none;
        border-radius: var(--radius-md, 0.5rem);
        transition: all var(--transition-fast, 150ms cubic-bezier(0.4, 0, 0.2, 1));
        position: relative;
    }

    .schedule-nav-bar a:hover {
        background: var(--color-gray-100, #F3F4F6);
        color: var(--color-gray-900, #111827);
        transform: translateY(-1px);
    }

    .schedule-nav-bar a.active {
        background: #ffffff;
        color: #2d3748;
        font-weight: var(--font-weight-semibold, 600);
        box-shadow: 0 0 0 1px #e2e8f0;
    }

    .schedule-nav-bar a.active::after {
        content: \'\';
        position: absolute;
        bottom: -1px;
        left: 50%;
        transform: translateX(-50%);
        width: 70%;
        height: 3px;
        background: #4a5568;
        border-radius: 2px 2px 0 0;
    }

    .back-nav {
        background-color: var(--color-gray-100, #F3F4F6);
        color: var(--color-gray-700, #374151) !important;
        font-weight: var(--font-weight-medium, 500);
        border: 1px solid var(--color-gray-200, #E5E7EB);
    }

    .back-nav:hover {
        background-color: var(--color-gray-200, #E5E7EB) !important;
        border-color: var(--color-gray-300, #D1D5DB);
    }

    /* Notification Badge - Red Circle Only */
    .notification-dot {
        position: relative;
    }

    .notification-dot.has-notifications::after {
        content: \'\';
        position: absolute;
        top: -4px;
        right: -4px;
        width: 12px;
        height: 12px;
        background: #EF4444;
        border-radius: 50%;
        border: 2px solid #FFFFFF;
        display: block;
    }

    .notification-dot[data-count="0"]::after {
        display: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .schedule-nav-content {
            flex-direction: column;
            gap: var(--space-4, 1rem);
        }

        .schedule-nav-links {
            width: 100%;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .schedule-nav-bar a {
            font-size: var(--font-size-xs, 0.75rem);
            padding: var(--space-2, 0.5rem) var(--space-3, 0.75rem);
        }
    }
</style>
';

// Function to include navigation bar for student side
function include_student_schedule_navigation($current_page = "") {
    global $SCHEDULE_LINKS, $NAV_STYLE;
    
    // Get unread notification count
    $unread_count = get_unread_schedule_notification_count();
    $notification_class = $unread_count > 0 ? 'notification-dot has-notifications' : 'notification-dot';
    
    echo $NAV_STYLE;
    echo '<div class="schedule-nav-bar">
            <div class="schedule-nav-content">
                <div>
                    <a href="'.$SCHEDULE_LINKS['STUDENT_HOME'].'" class="back-nav">← Back to Home</a>
                </div>
                <div class="schedule-nav-links">
                    <a href="'.$SCHEDULE_LINKS['DASHBOARD'].'" class="'.($current_page === "dashboard" ? 'active' : '').'">Dashboard</a>
                    <a href="'.$SCHEDULE_LINKS['ALL_SCHEDULES'].'" class="'.($current_page === "view" ? 'active' : '').'">Browse Schedules</a>
                    <a href="'.$SCHEDULE_LINKS['CALENDAR_VIEW'].'" class="'.($current_page === "calendar" ? 'active' : '').'">Calendar View</a>
                    <a href="'.$SCHEDULE_LINKS['NOTIFICATIONS'].'" class="'.$notification_class.' '.($current_page === "notifications" ? 'active' : '').'" data-count="'.$unread_count.'">Notifications</a>
                </div>
            </div>
          </div>';
}
?>
