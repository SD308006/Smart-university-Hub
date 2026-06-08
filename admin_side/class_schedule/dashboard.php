<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../UHab/admin/index.php');
    exit;
}
require_once '../../db/db.php';
require_once '../../UHab/admin/inc/essentials.php';
adminLogin();
// Fetch schedule stats
$total_schedules = $pdo->query("SELECT COUNT(*) FROM class_schedule")->fetchColumn();
$upcoming_schedules = $pdo->query("SELECT COUNT(*) FROM class_schedule WHERE schedule_date >= CURDATE()")->fetchColumn();
$active_schedules = $total_schedules; // For now, all are active
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Schedule Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Dashboard layout with sidebar */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: #343a40;
            color: white;
            padding: 20px 0;
            transition: all 0.3s ease;
            overflow-y: auto;
            z-index: 1000;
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
            margin-left: 250px;
            background-color: #f8f9fa;
            padding: 20px;
            width: calc(100% - 250px);
            overflow-x: visible;
        }

        .content-wrapper {
            width: 100%;
            padding: 0;
        }

        body { background: #f5f7fa; }
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
            position: relative;
        }
        .dashboard-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .dashboard-header p {
            margin: 8px 0 0 0;
            font-size: 1rem;
            opacity: 0.95;
            font-weight: 500;
        }
        .nav-bar {
            display: flex;
            gap: 15px;
            background: transparent;
            padding: 0;
            align-items: center;
            margin: 0 auto 20px auto;
            justify-content: center;
        }
        .nav-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            background: #0bc5ea;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(11, 197, 234, 0.2);
        }
        .nav-btn:hover {
            background: #0891b2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 197, 234, 0.3);
        }
        .nav-btn.active {
            background: linear-gradient(135deg, #0bc5ea, #0891b2);
            color: #fff;
        }
        .nav-btn .icon {
            font-size: 1.1rem;
        }
        .stats-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }
        .stats-section h2 {
            color: #2d3748;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }
        .stat-card {
            text-align: left;
            padding: 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1rem;
            font-weight: 600;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .stat-card .stat-icon {
            font-size: 2rem;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 10px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 50px;
        }
        .stat-card.blue {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        .stat-card.purple {
            background: linear-gradient(135deg, #9f7aea, #805ad5);
        }
        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 4px;
            display: block;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.95;
            font-weight: 500;
            display: block;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 15px;
            }

            .dashboard-header {
                padding: 20px;
            }

            .dashboard-header h1 {
                font-size: 1.5rem;
            }

            .dashboard-header p {
                font-size: 0.9rem;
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
            
            .stat-card {
                padding: 18px;
            }
        }

        /* Toggle button for mobile */
        .sidebar-toggle {
            display: none;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .sidebar-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        @media (max-width: 768px) {
            .sidebar-toggle {
                display: block;
            }

            .sidebar {
                position: fixed;
                left: -250px;
                transition: left 0.3s ease;
                z-index: 1001;
            }

            .sidebar.show {
                left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php require_once '../../UHab/admin/inc/dashboard_sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <div class="content-wrapper">
                <div class="dashboard-header">
                    <h1><span class="stat-icon">📅</span>Class Schedule Dashboard</h1>
                    <p>Manage, create, and view all class schedules in one place.</p>
                </div>
                <div class="nav-bar">
                    <button class="nav-btn active" onclick="window.location.href='create_schedule.php'"><span class="icon">➕</span> Create Schedule</button>
                    <button class="nav-btn" onclick="window.location.href='manage_schedules.php'"><span class="icon">📁</span> Manage Schedules</button>

                </div>
                <div class="stats-section">
                    <h2>Schedule Statistics</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <span class="stat-icon">🗓️</span>
                            <span class="stat-number"><?php echo $total_schedules; ?></span>
                            <span class="stat-label">Total Schedules</span>
                        </div>
                        <div class="stat-card blue">
                            <span class="stat-icon">⏳</span>
                            <span class="stat-number"><?php echo $upcoming_schedules; ?></span>
                            <span class="stat-label">Upcoming Schedules</span>
                        </div>
                        <div class="stat-card purple">
                            <span class="stat-icon">✅</span>
                            <span class="stat-number"><?php echo $active_schedules; ?></span>
                            <span class="stat-label">Active Schedules</span>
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