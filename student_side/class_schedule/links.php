<?php
// Common links for student class schedule section
$SCHEDULE_LINKS = [
    'DASHBOARD' => '/Final_year/student_side/class_schedule/dashboard.php',
    'ALL_SCHEDULES' => '/Final_year/student_side/class_schedule/view_schedule.php',
    'CALENDAR_VIEW' => '/Final_year/student_side/class_schedule/calendar_view.php',
    'NOTIFICATIONS' => '/Final_year/student_side/class_schedule/notifications.php',
    'STUDENT_HOME' => '/Final_year/student_side/reg_student/access.php'
];

// Common styling for navigation
$NAV_STYLE = '
<style>
    .schedule-nav-bar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 15px 30px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .schedule-nav-bar a {
        color: white;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 600;
    }
    
    .schedule-nav-bar a:not(.back-nav) {
        background: #e0e7ff;
        color: #2563eb;
    }
    
    .schedule-nav-bar a:not(.back-nav):hover,
    .schedule-nav-bar a:not(.back-nav)[style*="background-color"] {
        background: #2563eb !important;
        color: #fff !important;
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
</style>
';

// Function to include navigation bar for student side
function include_student_schedule_navigation($current_page = "") {
    global $SCHEDULE_LINKS, $NAV_STYLE;
    echo $NAV_STYLE;
    echo '<div class="schedule-nav-bar">
            <div>
                <a href="'.$SCHEDULE_LINKS['STUDENT_HOME'].'" class="back-nav">← Back to Dashboard</a>
            </div>
            <div>
                <a href="'.$SCHEDULE_LINKS['DASHBOARD'].'" '.($current_page === "dashboard" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Dashboard</a>
                <a href="'.$SCHEDULE_LINKS['ALL_SCHEDULES'].'" '.($current_page !== "dashboard" && $current_page !== "calendar" && $current_page !== "notifications" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Browse All Schedules</a>
                <a href="'.$SCHEDULE_LINKS['CALENDAR_VIEW'].'" '.($current_page === "calendar" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Calendar View</a>
                <a href="'.$SCHEDULE_LINKS['NOTIFICATIONS'].'" '.($current_page === "notifications" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Notifications</a>
            </div>
          </div>';
}
?>
