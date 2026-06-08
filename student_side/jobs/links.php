<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';

// Function to get unread notification count
function get_unread_notification_count() {
    if (!isset($_SESSION['uId'])) {
        return 0;
    }

    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE student_id = ? AND is_read = 0");
        $stmt->execute([$_SESSION['uId']]);
        $result = $stmt->fetch();
        return (int)$result['count'];
    } catch(PDOException $e) {
        return 0;
    }
}

// Common links for student job section
$JOB_LINKS = [
    'DASHBOARD' => './dashboard.php',
    'BROWSE_JOBS' => './jobs.php',
    'APPLY' => './job_apply.php',
    'HISTORY' => './job_history.php',
    'NOTIFICATIONS' => './job_notifications.php',
    'STUDENT_HOME' => '../student/access.php'
];

// Include the SaaS design system
echo '<link rel="stylesheet" href="saas-design-system.css">';

// Common styling for navigation
$NAV_STYLE = '
<style>
    /* Modern SaaS Navigation Bar - Enhanced */
    .job-nav-bar {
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

    .job-nav-content {
        max-width: var(--container-max-width, 1280px);
        margin: 0 auto;
        padding: 0 var(--space-6, 1.5rem);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: var(--space-6, 1.5rem);
    }

    .job-nav-links {
        display: flex;
        gap: var(--space-2, 0.5rem);
        align-items: center;
    }

    .job-nav-bar a {
        padding: var(--space-2, 0.5rem) var(--space-4, 1rem);
        font-size: var(--font-size-sm, 0.875rem);
        font-weight: var(--font-weight-medium, 500);
        color: var(--color-gray-700, #374151);
        text-decoration: none;
        border-radius: var(--radius-md, 0.5rem);
        transition: all var(--transition-fast, 150ms cubic-bezier(0.4, 0, 0.2, 1));
        position: relative;
    }

    .job-nav-bar a:hover {
        background: var(--color-gray-100, #F3F4F6);
        color: var(--color-gray-900, #111827);
        transform: translateY(-1px);
    }

    .job-nav-bar a.active {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: var(--color-primary, #6366F1);
        font-weight: var(--font-weight-semibold, 600);
        box-shadow: 0 0 0 1px rgba(99, 102, 241, 0.2);
    }

    .job-nav-bar a.active::after {
        content: \'\';
        position: absolute;
        bottom: -1px;
        left: 50%;
        transform: translateX(-50%);
        width: 70%;
        height: 3px;
        background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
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

    /* Notification Badge */
    .notification-dot {
        position: relative;
    }

    .notification-dot.has-notifications::after {
        content: attr(data-count);
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 18px;
        height: 18px;
        padding: 0 4px;
        background: var(--color-error, #EF4444);
        color: var(--color-white, #FFFFFF);
        font-size: 10px;
        font-weight: var(--font-weight-bold, 700);
        border-radius: var(--radius-full, 9999px);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--color-white, #FFFFFF);
    }

    .notification-dot[data-count="0"]::after {
        display: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .job-nav-content {
            flex-direction: column;
            gap: var(--space-4, 1rem);
        }

        .job-nav-links {
            width: 100%;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .job-nav-bar a {
            font-size: var(--font-size-xs, 0.75rem);
            padding: var(--space-2, 0.5rem) var(--space-3, 0.75rem);
        }
    }
</style>
';

// Function to include navigation bar
function include_job_navigation($current_page = "") {
    global $JOB_LINKS, $NAV_STYLE;

    // Get unread notification count
    $unread_count = get_unread_notification_count();
    $notification_class = $unread_count > 0 ? 'notification-dot has-notifications' : 'notification-dot';

    echo $NAV_STYLE;
    echo '<div class="job-nav-bar">
            <div class="job-nav-content">
                <div>
                    <a href="'.$JOB_LINKS['STUDENT_HOME'].'" class="back-nav">← Back to Home</a>
                </div>
                <div class="job-nav-links">
                    <a href="'.$JOB_LINKS['DASHBOARD'].'" class="'.($current_page == "dashboard" ? 'active' : '').'">Dashboard</a>
                    <a href="'.$JOB_LINKS['BROWSE_JOBS'].'" class="'.($current_page == "browse" ? 'active' : '').'">Browse Jobs</a>
                    <a href="'.$JOB_LINKS['HISTORY'].'" class="'.($current_page == "history" ? 'active' : '').'">My Applications</a>
                    <a href="'.$JOB_LINKS['NOTIFICATIONS'].'" class="'.$notification_class.' '.($current_page == "notifications" ? 'active' : '').'" data-count="'.$unread_count.'">Notifications</a>
                </div>
            </div>
          </div>';
}
?>
