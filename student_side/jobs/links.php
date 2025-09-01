<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../../UHab/student/base.php');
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
    'STUDENT_HOME' => '../reg_student/access.php'
];

// Common styling for navigation
$NAV_STYLE = '
<style>
    .job-nav-bar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 15px 30px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .job-nav-bar a {
        color: white;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 5px;
        transition: all 0.3s ease;
    }
    
    .job-nav-bar a:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }
    
    .back-nav {
        background-color: white;
        color: #667eea !important;
        font-weight: 500;
    }
    
    .back-nav:hover {
        background-color: #f8f9fa !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .notification-dot {
        position: relative;
    }

    .notification-dot.has-notifications::after {
        content: attr(data-count);
        position: absolute;
        top: -8px;
        right: -8px;
        min-width: 18px;
        height: 18px;
        background-color: #e53e3e;
        color: white;
        border-radius: 50%;
        font-size: 10px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
        border: 2px solid white;
    }

    .notification-dot[data-count="0"]::after {
        display: none;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.7; }
        100% { transform: scale(1); opacity: 1; }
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
            <div>
                <a href="'.$JOB_LINKS['STUDENT_HOME'].'" class="back-nav">← Back to Home</a>
            </div>
            <div>
                <a href="'.$JOB_LINKS['DASHBOARD'].'" '.($current_page == "dashboard" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Dashboard</a>
                <a href="'.$JOB_LINKS['BROWSE_JOBS'].'" '.($current_page == "browse" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Browse Jobs</a>
                <a href="'.$JOB_LINKS['HISTORY'].'" '.($current_page == "history" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Application History</a>
                <a href="'.$JOB_LINKS['NOTIFICATIONS'].'" class="'.$notification_class.'" data-count="'.$unread_count.'" '.($current_page == "notifications" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Notifications</a>
            </div>
          </div>';
}
?>
