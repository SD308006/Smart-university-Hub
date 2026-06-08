<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}
require_once '../../db/db.php';
require_once '../../UHab/admin/inc/essentials.php';
adminLogin();

// Only superadmin, job_manager, and employee_admin can access
if (!isSuperAdmin() && !isJobManager() && !isEmployeeAdmin()) {
    header('Location: ../../UHab/admin/dashboard.php');
    exit;
}

// Build queries based on role
$role_condition = "";
$role_params = [];

if (!isSuperAdmin()) {
    $admin_company = getAdminCompany();
    if (!empty($admin_company)) {
        $role_condition = " AND company_name = ?";
        $role_params = [$admin_company];
    }
}

// Fetch schedule stats with role-based filtering
$total_jobs_query = "SELECT COUNT(*) FROM jobs WHERE 1=1" . $role_condition;
$total_jobs_stmt = $pdo->prepare($total_jobs_query);
$total_jobs_stmt->execute($role_params);
$total_jobs = $total_jobs_stmt->fetchColumn();

$active_jobs_query = "SELECT COUNT(*) FROM jobs WHERE deadline >= CURDATE()" . $role_condition;
$active_jobs_stmt = $pdo->prepare($active_jobs_query);
$active_jobs_stmt->execute($role_params);
$active_jobs = $active_jobs_stmt->fetchColumn();

// For applications, we need to join with jobs to filter by company
$applications_condition = "";
$applications_params = [];

if (!isSuperAdmin()) {
    $admin_company = getAdminCompany();
    if (!empty($admin_company)) {
        $applications_condition = " AND j.company_name = ?";
        $applications_params = [$admin_company];
    }
}

$total_applications_query = "SELECT COUNT(*) FROM applications a JOIN jobs j ON a.job_id = j.id WHERE 1=1" . $applications_condition;
$total_applications_stmt = $pdo->prepare($total_applications_query);
$total_applications_stmt->execute($applications_params);
$total_applications = $total_applications_stmt->fetchColumn();

$pending_applications_query = "SELECT COUNT(*) FROM applications a JOIN jobs j ON a.job_id = j.id WHERE a.status = 'Pending'" . $applications_condition;
$pending_applications_stmt = $pdo->prepare($pending_applications_query);
$pending_applications_stmt->execute($applications_params);
$pending_applications = $pending_applications_stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Management Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
        }

        /* Dashboard layout with sidebar */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            transition: all 0.3s ease;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid #495057;
            margin-bottom: 20px;
        }

        .sidebar-header h4 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-menu li {
            margin-bottom: 5px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #adb5bd;
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 5px;
            margin: 0 10px;
        }

        .nav-menu a:hover {
            background-color: #495057;
            color: white;
        }

        .nav-menu a.active {
            background-color: #007bff;
            color: white;
        }

        .nav-icon {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            font-size: 1.2rem;
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
        }

        .sidebar-toggle {
            display: none;
            padding: 10px 20px;
            margin-bottom: 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 40px;
            color: white;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        }

        .header-icon {
            font-size: 5rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 15px;
        }

        .header-content h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
        }

        .header-content p {
            margin: 10px 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .quick-btn {
            background: linear-gradient(135deg, #0bc5ea, #00b5d8);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .quick-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(11, 197, 234, 0.3);
            color: white;
        }

        .quick-btn.yellow {
            background: linear-gradient(135deg, #f6ad55, #ed8936);
        }

        .quick-btn.yellow:hover {
            box-shadow: 0 8px 25px rgba(246, 173, 85, 0.3);
        }

        /* Statistics Section */
        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
        }

        .stat-card.blue {
            background: linear-gradient(135deg, #4299e1, #3182ce);
            color: white;
        }

        .stat-card.purple {
            background: linear-gradient(135deg, #9f7aea, #805ad5);
            color: white;
        }

        .stat-card.orange {
            background: linear-gradient(135deg, #ed8936, #dd6b20);
            color: white;
        }

        .stat-icon-box {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px;
            border-radius: 12px;
            font-size: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-content {
            flex: 1;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 1rem;
            font-weight: 500;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
                z-index: 1000;
            }

            .sidebar.show {
                margin-left: 0;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 15px;
            }

            .sidebar-toggle {
                display: block;
            }

            .dashboard-header {
                flex-direction: column;
                text-align: center;
                padding: 25px;
            }

            .header-content h1 {
                font-size: 1.8rem;
            }

            .header-content p {
                font-size: 0.95rem;
            }

            .quick-actions {
                flex-direction: column;
            }

            .quick-btn {
                width: 100%;
                justify-content: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 20px;
            }

            .links-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h4>Admin Panel</h4>
            </div>
            <ul class="nav-menu">
                <li><a href="/Final_year/UHab/admin/dashboard.php">
                    <span class="nav-icon">🏠</span>
                    Dashboard
                </a></li>
                <?php if (isSuperAdmin()): ?>
                <li><a href="/Final_year/UHab/admin/users.php">
                    <span class="nav-icon">👥</span>
                    Students
                </a></li>
                <?php endif; ?>
                <?php if (isSuperAdmin() || isEmployeeAdmin() || isJobManager()): ?>
                <li><a href="dashboard.php" class="active">
                    <span class="nav-icon">💼</span>
                    Job & Applications Management
                </a></li>
                <li><a href="jobs.php">
                    <span class="nav-icon">📋</span>
                    Manage Jobs
                </a></li>
                <li><a href="job_applications.php">
                    <span class="nav-icon">👥</span>
                    Applications
                </a></li>
                <li><a href="job_create.php">
                    <span class="nav-icon">➕</span>
                    Create Job
                </a></li>
                <?php endif; ?>
                <?php if (isSuperAdmin() || isUniversityStaff() || isScheduleManager()): ?>
                <li><a href="/Final_year/admin_side/class_schedule/dashboard.php">
                    <span class="nav-icon">📅</span>
                    Class Schedule
                </a></li>
                <?php endif; ?>
                <?php if (isSuperAdmin()): ?>
                <li><a href="/Final_year/admin_side/feedback/feedback.php">
                    <span class="nav-icon">💬</span>
                    Feedback
                </a></li>
                <li><a href="/Final_year/admin_side/events/dynamic_calendar.php">
                    <span class="nav-icon">📅</span>
                    Events
                </a></li>
                <li><a href="/Final_year/admin_side/contests/display.php">
                    <span class="nav-icon">🏆</span>
                    Contests
                </a></li>
                <li><a href="/Final_year/admin_side/calculator.php">
                    <span class="nav-icon">🧮</span>
                    Calculator
                </a></li>
                <li><a href="/Final_year/admin_side/Poll/poll.php">
                    <span class="nav-icon">📚</span>
                    Make Poll
                </a></li>
                <li><a href="/Final_year/admin_side/settings.php">
                    <span class="nav-icon">⚙️</span>
                    Settings
                </a></li>
                <?php endif; ?>
                <li><a href="/Final_year/UHab/admin/logout.php">
                    <span class="nav-icon">🚪</span>
                    Logout
                </a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>
            
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="header-icon">💼</div>
                <div class="header-content">
                    <h1>Job & Applications Dashboard</h1>
                    <p>Manage, create, and review all job postings and applications in one place.</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="job_create.php" class="quick-btn">➕ Create New Job</a>
                <a href="jobs.php" class="quick-btn yellow">📋 Manage Jobs</a>
                <a href="job_applications.php" class="quick-btn" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">👥 Job Applications</a>
            </div>

            <!-- Statistics Section -->
            <h2 class="section-title">Job Statistics</h2>
            <div class="stats-grid">
                <div class="stat-card green">
                    <div class="stat-icon-box">📊</div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $total_jobs; ?></div>
                        <div class="stat-label">Total Jobs</div>
                    </div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon-box">⏳</div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $active_jobs; ?></div>
                        <div class="stat-label">Active Jobs</div>
                    </div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon-box">✅</div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $total_applications; ?></div>
                        <div class="stat-label">Total Applications</div>
                    </div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-icon-box">⏰</div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $pending_applications; ?></div>
                        <div class="stat-label">Pending Review</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.querySelector('.sidebar-toggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && event.target !== toggleBtn) {
                    sidebar.classList.remove('show');
                }
            }
        });
    </script>
</body>
</html>
