<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../UHab/admin/index.php');
    exit;
}
require_once '../../db/db.php';
require_once 'links.php';
// Fetch schedule stats
$total_jobs = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$active_jobs = $pdo->query("SELECT COUNT(*) FROM jobs WHERE deadline >= CURDATE()")->fetchColumn();
$total_applications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$pending_applications = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'Pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Management Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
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
            text-decoration: none;
        }

        .nav-menu a.active {
            background-color: #007bff;
            color: white;
        }

        .nav-icon {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            flex: 1;
            background-color: #f8f9fa;
            padding: 20px;
        }

        .content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
        }

        body { background: #f5f7fa; }
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
        }
        .dashboard-header h1 {
            margin: 0;
            font-size: 2.7rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }
        .dashboard-header p {
            margin: 10px 0 0 0;
            font-size: 1.2rem;
            opacity: 0.95;
            font-weight: 500;
        }
        .nav-bar {
            display: flex;
            gap: 18px;
            background: transparent;
            padding: 0 0 0 0;
            align-items: center;
            margin: 0 auto 30px auto;
            justify-content: center;
        }
        .nav-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            border: none;
            border-radius: 12px;
            font-size: 1.15rem;
            font-weight: 600;
            background: #f3f7fa;
            color: #222;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .nav-btn.active {
            background: #06b6d4;
            color: #fff;
        }
        .nav-btn .icon {
            font-size: 1.3rem;
        }
        .stats-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .stats-section h2 {
            color: #222;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 24px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 28px;
        }
        .stat-card {
            text-align: left;
            padding: 28px 24px;
            border-radius: 18px;
            background: linear-gradient(135deg, #38e97b 0%, #43e97b 100%);
            color: white;
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 1.3rem;
            font-weight: 600;
        }
        .stat-card .stat-icon {
            font-size: 2.2rem;
            background: #fff;
            border-radius: 8px;
            padding: 6px 10px;
            color: #222;
            margin-right: 10px;
        }
        .stat-card.blue {
            background: linear-gradient(135deg,#3182ce 0%,#6b8dd6 100%);
        }
        .stat-card.purple {
            background: linear-gradient(135deg,#805ad5 0%,#b794f4 100%);
        }
        .stat-number {
            font-size: 2.1rem;
            font-weight: 800;
            margin-bottom: 2px;
            margin-right: 8px;
        }
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.95;
            font-weight: 500;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                order: 2;
            }

            .main-content {
                order: 1;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .nav-bar {
                flex-direction: column;
                gap: 10px;
            }

            .nav-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Toggle button for mobile */
        .sidebar-toggle {
            display: none;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .sidebar-toggle {
                display: block;
            }

            .sidebar {
                display: none;
            }

            .sidebar.show {
                display: block;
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
                <li><a href="../UHab/admin/dashboard.php">
                    <span class="nav-icon">🏠</span>
                    Dashboard
                </a></li>
                <li><a href="../UHab/admin/users.php">
                    <span class="nav-icon">👥</span>
                    Students
                </a></li>
                <li><a href="dashboard.php" class="active">
                    <span class="nav-icon">💼</span>
                    Job & Applications Management
                </a></li>
                <li><a href="../class_schedule/dashboard.php">
                    <span class="nav-icon">📅</span>
                    Class Schedule
                </a></li>
                <li><a href="../feedback/feedback.php">
                    <span class="nav-icon">💬</span>
                    Feedback
                </a></li>
                <li><a href="../events/dynamic_calendar.php">
                    <span class="nav-icon">📅</span>
                    Events
                </a></li>
                <li><a href="../contests/display.php">
                    <span class="nav-icon">🏆</span>
                    Contests
                </a></li>
                <li><a href="../calculator.php">
                    <span class="nav-icon">🧮</span>
                    Calculator
                </a></li>
                <li><a href="../Poll/poll.php">
                    <span class="nav-icon">📚</span>
                    Make Poll
                </a></li>
                <li><a href="../settings.php">
                    <span class="nav-icon">⚙️</span>
                    Settings
                </a></li>
                <li><a href="../UHab/admin/logout.php">
                    <span class="nav-icon">🚪</span>
                    Logout
                </a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <div class="content-wrapper">
                <div class="dashboard-header">
                    <h1><span class="stat-icon">💼</span>Job Management Dashboard</h1>
                    <p>Manage job posts, applications, and track system performance.</p>
                </div>
                <div class="nav-bar">
                    <button class="nav-btn active" onclick="window.location.href='job_create.php'"><span class="icon">➕</span> Create Job</button>
                    <button class="nav-btn" onclick="window.location.href='jobs.php'"><span class="icon">📁</span> Manage Jobs</button>
                    <button class="nav-btn" onclick="window.location.href='job_applications.php'"><span class="icon">👥</span> Applications</button>
                </div>
                <div class="stats-section">
                    <h2>Job Statistics</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <span class="stat-icon">📋</span>
                            <span class="stat-number"><?php echo $total_jobs; ?></span>
                            <span class="stat-label">Total Jobs</span>
                        </div>
                        <div class="stat-card blue">
                            <span class="stat-icon">✅</span>
                            <span class="stat-number"><?php echo $active_jobs; ?></span>
                            <span class="stat-label">Active Jobs</span>
                        </div>
                        <div class="stat-card purple">
                            <span class="stat-icon">📩</span>
                            <span class="stat-number"><?php echo $total_applications; ?></span>
                            <span class="stat-label">Total Applications</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-icon">⏳</span>
                            <span class="stat-number"><?php echo $pending_applications; ?></span>
                            <span class="stat-label">Pending Applications</span>
                        </div>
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

        // Auto-hide sidebar on mobile when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.querySelector('.sidebar-toggle');

            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    </script>
</body>
</html>