<?php
// Common links for job section
$JOB_LINKS = [
    'DASHBOARD' => '/Final_year/admin_side/jobs/dashboard.php',
    'JOBS' => '/Final_year/admin_side/jobs/jobs.php',
    'CREATE_JOB' => '/Final_year/admin_side/jobs/job_create.php',
    'APPLICATIONS' => '/Final_year/admin_side/jobs/job_applications.php',
    'ADMIN_DASHBOARD' => '/Final_year/admin_side/index.php'
];

// Common styling for navigation
$JOB_NAV_STYLE = '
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
</style>
';

// Function to include navigation bar for admin side jobs
function include_admin_job_navigation($current_page = "") {
    global $JOB_LINKS, $JOB_NAV_STYLE;

    // Get user role
    $user_role = $_SESSION['role'] ?? 'super_admin';

    echo $JOB_NAV_STYLE;
    echo '<div class="job-nav-bar">
            <div>
                <a href="'.$JOB_LINKS['ADMIN_DASHBOARD'].'" class="back-nav">← Back to Admin Dashboard</a>
            </div>
            <div>';

    // Show all navigation for super_admin
    if ($user_role === 'super_admin') {
        echo '<a href="'.$JOB_LINKS['DASHBOARD'].'" '.($current_page == "dashboard" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Dashboard</a>
              <a href="'.$JOB_LINKS['JOBS'].'" '.($current_page == "jobs" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>All Jobs</a>
              <a href="'.$JOB_LINKS['CREATE_JOB'].'" '.($current_page == "create" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Create Job</a>
              <a href="'.$JOB_LINKS['APPLICATIONS'].'" '.($current_page == "applications" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Applications</a>';
    } else {
        // Limited navigation for employer
        echo '<a href="'.$JOB_LINKS['DASHBOARD'].'" '.($current_page == "dashboard" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>My Dashboard</a>
              <a href="'.$JOB_LINKS['JOBS'].'" '.($current_page == "jobs" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>My Jobs</a>
              <a href="'.$JOB_LINKS['CREATE_JOB'].'" '.($current_page == "create" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>Create Job</a>
              <a href="'.$JOB_LINKS['APPLICATIONS'].'" '.($current_page == "applications" ? 'style="background-color: rgba(255, 255, 255, 0.2);"' : '').'>My Applications</a>';
    }

    echo '</div>
          </div>';
}
?>
