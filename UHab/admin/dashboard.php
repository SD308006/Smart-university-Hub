<?php
require('inc/essentials.php');
adminLogin(); // Ensures session protection
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Panel - Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Custom CSS -->
  <style>
    /* Sky blue header background */
    .header-skyblue {
      background-color: #2b82a5ff; /* Sky Blue */
      color: #fff; /* White text */
    }

    /* Logout button styling for contrast */
    .btn-logout {
      background-color: white;
      color: #01040fff;
      border: 1px solid #abd7e9ff;
      transition: background-color 0.3s, color 0.3s;
    }

    .btn-logout:hover {
      background-color: #214761ff; /* Slightly darker sky blue */
      color: white;
      border-color: #5dade2;
    }

    /* Dashboard layout */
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

    .content-header {
      background: white;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease;
    }

    .stat-card:hover {
      transform: translateY(-5px);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: bold;
      color: #007bff;
      margin-bottom: 10px;
    }

    .stat-label {
      color: #6c757d;
      font-size: 1.1rem;
    }

    .quick-actions {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .quick-actions h3 {
      margin-bottom: 20px;
      color: #343a40;
    }

    .actions-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
    }

    .action-btn {
      display: block;
      padding: 15px;
      background: linear-gradient(135deg, #007bff, #0056b3);
      color: white;
      text-decoration: none;
      border-radius: 8px;
      text-align: center;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .action-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,123,255,0.3);
      color: white;
      text-decoration: none;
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
      
      .actions-grid {
        grid-template-columns: 1fr;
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
  <link rel="stylesheet" href="css/common.css" />
</head>
<body class="bg-light">
  <div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <h4>Admin Panel</h4>
      </div>
      <ul class="nav-menu">
        <li><a href="dashboard.php" class="active">
          <span class="nav-icon">🏠</span>
          Dashboard
        </a></li>
        <li><a href="users.php">
          <span class="nav-icon">👥</span>
          Students
        </a></li>
        <li><a href="../../admin_side/jobs/dashboard.php">
            <span class="nav-icon">💼</span>
            Job & Applications Management
        </a></li>
        <li><a href="../../admin_side/class_schedule/dashboard.php">
          <span class="nav-icon">📅</span>
          Class Schedule
        </a></li>
        <li><a href="../../admin_side/feedback/feedback.php">
          <span class="nav-icon">💬</span>
          Feedback
        </a></li>
        <li><a href="../../admin_side/events/dynamic_calendar.php">
          <span class="nav-icon">📅</span>
          Events
        </a></li>
        <li><a href="../../admin_side/contests/display.php">
          <span class="nav-icon">🏆</span>
          Contests
        </a></li>
        <li><a href="../../admin_side/calculator.php">
          <span class="nav-icon">🧮</span>
          Calculator
        </a></li>
        <li><a href="../../admin_side/Poll/poll.php">
          <span class="nav-icon">📚</span>
          Make Poll
        </a></li>
        <li><a href="../../admin_side/settings.php">
          <span class="nav-icon">⚙️</span>
          Settings
        </a></li>
        <li><a href="logout.php">
          <span class="nav-icon">🚪</span>
          Logout
        </a></li>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>
      
      <div class="content-header">
        <div class="d-flex justify-content-between align-items-center">
          <h2>Welcome to Admin Dashboard</h2>
          <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-number">1,250</div>
          <div class="stat-label">Total Students</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">45</div>
          <div class="stat-label">Active Jobs</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">320</div>
          <div class="stat-label">Applications</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">25</div>
          <div class="stat-label">Events</div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="quick-actions">
        <h3>Quick Actions</h3>
        <div class="actions-grid">
          <a href="../../admin_side/jobs.php" class="action-btn">
            <span style="font-size: 1.5rem; display: block; margin-bottom: 8px;">💼</span>
            Manage Jobs
          </a>
          <a href="../../admin_side/job_applications.php" class="action-btn">
            <span style="font-size: 1.5rem; display: block; margin-bottom: 8px;">📋</span>
            View Applications
          </a>
          <a href="../../admin_side/students.php" class="action-btn">
            <span style="font-size: 1.5rem; display: block; margin-bottom: 8px;">👥</span>
            Manage Students
          </a>
          <a href="../../admin_side/feedback.php" class="action-btn">
            <span style="font-size: 1.5rem; display: block; margin-bottom: 8px;">💬</span>
            View Feedback
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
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