<?php
// Common links for class schedule section
$SCHEDULE_LINKS = [
    'DASHBOARD' => '/Final_year/admin_side/class_schedule/dashboard.php',
    'CREATE_SCHEDULE' => '/Final_year/admin_side/class_schedule/create_schedule.php',
    'EDIT_SCHEDULE' => '/Final_year/admin_side/class_schedule/edit_schedule.php',
    'MANAGE_SCHEDULES' => '/Final_year/admin_side/class_schedule/manage_schedules.php',
    'ADMIN_HOME' => '/Final_year/UHab/admin/dashboard.php'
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
        border-radius: 5px;
        transition: all 0.3s ease;
    }
    
    .schedule-nav-bar a:hover {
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
</style>
';

// Function to include navigation bar for admin side
function include_admin_schedule_navigation($current_page = "") {
    global $SCHEDULE_LINKS, $NAV_STYLE;
    echo $NAV_STYLE;
    echo '<div class="schedule-nav-bar">
            <div>
                <a href="'.$SCHEDULE_LINKS['ADMIN_HOME'].'" class="back-nav">← Back to Dashboard</a>
            </div>
            <div>
                <a href="'.$SCHEDULE_LINKS['DASHBOARD'].'" '.($current_page == "dashboard" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Dashboard</a>
                <a href="'.$SCHEDULE_LINKS['CREATE_SCHEDULE'].'" '.($current_page == "create" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Create Schedule</a>
                <a href="'.$SCHEDULE_LINKS['MANAGE_SCHEDULES'].'" '.($current_page == "manage" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Manage Schedules</a>
            </div>
          </div>';
}
?>
