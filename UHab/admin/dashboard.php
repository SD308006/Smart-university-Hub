<?php
session_start();
require('inc/essentials.php');
adminLogin(); // Ensures session protection

// Redirect schedule manager to their dashboard
if (isScheduleManager() && !isSuperAdmin()) {
    header('Location: /Final_year/admin_side/class_schedule/dashboard.php');
    exit;
}

// Redirect event manager to their dashboard
if (isEventManager() && !isSuperAdmin()) {
    header('Location: /Final_year/admin_side/events/dynamic_calendar.php');
    exit;
}

// Redirect contest manager to their dashboard
if (isContestManager() && !isSuperAdmin()) {
    header('Location: /Final_year/admin_side/contests/display.php');
    exit;
}

// Redirect poll manager to their dashboard
if (isPollManager() && !isSuperAdmin()) {
    header('Location: /Final_year/admin_side/Poll/poll.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Panel - Dashboard</title>
    <!-- cldr -->

  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Custom CSS -->
  <style>
    .header-skyblue {
      background-color: #2b82a5ff;
      color: #fff;
    }

    .btn-logout {
      background-color: white;
      color: #01040fff;
      border: 1px solid #abd7e9ff;
      transition: background-color 0.3s, color 0.3s;
    }

    .btn-logout:hover {
      background-color: #214761ff;
      color: white;
      border-color: #5dade2;
    }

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


  

/* Quick Actions container */
.quick-actions {
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);

  display: flex;
  flex-direction: column;
  height: calc(100vh - 140px); /* fills page height below header */
}

/* Title */
.quick-actions h3 {
  margin-bottom: 20px;
  color: #343a40;
  flex-shrink: 0;
}

/* RIGHT aligned inside main content */
.vertical-actions {
  max-width: 320px;
  margin-left: auto;   /* ⭐ THIS moves it to the right */
}

/* Base action button */
.action-btn {
  background: linear-gradient(135deg, #007bff, #0056b3);
  color: white;
  text-decoration: none;
  transition: all 0.3s ease;
  font-weight: 500;
}

/* BIG vertical buttons */
.large-action {
  flex: 1;                     /* makes them stretch vertically */
  display: flex;
  align-items: center;
  padding: 25px;
  margin-bottom: 15px;
  font-size: 1.3rem;
  border-radius: 14px;
  text-align: left;
}

/* Remove margin from last button */
.large-action:last-child {
  margin-bottom: 0;
}

/* Hover effect */
.large-action:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0,123,255,0.35);
  color: white;
}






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
      .dashboard-container {
        flex-direction: column;
      }
    }





/* Whole page */
.dashboard-container {
  display: flex;
  height: 100vh;
}

/* Sidebar */
.sidebar {
  width: 240px;
  flex-shrink: 0;
}

/* Main content */
.main-content {
  flex: 1;
  padding: 20px;
  overflow: hidden;
}

/* 🔥 THIS IS THE FIX */
.dashboard-row {
  display: flex;
  gap: 20px;
  height: calc(100vh - 120px);
}

/* Calendar in the MIDDLE */
.calendar-section {
  flex: 1;
}

.calendar-card {
  height: 100%;
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Quick Actions RIGHT */
.quick-actions {
  width: 300px;
  display: flex;
  flex-direction: column;
  background: #f8f9fa;
  border-radius: 12px;
  padding: 20px;
}

/* Buttons stretch vertically */
.large-action {
  flex: 1;
  display: flex;
  align-items: center;
  font-size: 1.2rem;
  margin-bottom: 15px;
}

.large-action:last-child {
  margin-bottom: 0;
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
      <li><a href="dashboard.php" class="active"><span class="nav-icon">🏠</span>Dashboard</a></li>

      <?php if (isSuperAdmin()): ?>
      <li><a href="users.php"><span class="nav-icon">👥</span>Students</a></li>
      <li><a href="admin_management/index.php"><span class="nav-icon">👨‍💼</span>Admin Management</a></li>
      <?php endif; ?>

      <?php if (isSuperAdmin() || isEmployeeAdmin() || isJobManager()): ?>
      <li><a href="/Final_year/admin_side/jobs/dashboard.php"><span class="nav-icon">💼</span>Job & Applications Management</a></li>
      <?php endif; ?>

      <?php if (isSuperAdmin() || isUniversityStaff() || isScheduleManager()): ?>
      <li><a href="/Final_year/admin_side/class_schedule/dashboard.php"><span class="nav-icon">📅</span>Class Schedule</a></li>
      <?php endif; ?>

      <?php if (isSuperAdmin() || isEventManager()): ?>
      <li><a href="../../admin_side/events/dynamic_calendar.php"><span class="nav-icon">📅</span>Events</a></li>
      <?php endif; ?>

      <?php if (isSuperAdmin() || isContestManager()): ?>
      <li><a href="../../admin_side/contests/display.php"><span class="nav-icon">🏆</span>Contests</a></li>
      <?php endif; ?>

      <?php if (isSuperAdmin() || isPollManager()): ?>
      <li><a href="../../admin_side/Poll/poll.php"><span class="nav-icon">📚</span>Make Poll</a></li>
      <?php endif; ?>

      <?php if (isSuperAdmin()): ?>
      <li><a href="../../admin_side/feedback/feedback.php"><span class="nav-icon">💬</span>Feedback</a></li>
      <?php endif; ?>

      <li><a href="logout.php"><span class="nav-icon">🚪</span>Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <!-- Main Content -->
<div class="main-content">
  <button class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>

  <div class="content-header d-flex justify-content-between align-items-center">
    <h2>Welcome to Admin Dashboard</h2>
    <a href="logout.php" class="btn btn-logout">Logout</a>
  </div>


   <!-- ⭐ CENTER ROW -->
    <div class="dashboard-row">

      <!-- CALENDAR (CENTER) -->
      <div class="calendar-section">
        <div class="calendar-card">
          <div id="adminCalendar"></div>
        </div>
      </div>

      <!-- QUICK ACTIONS (RIGHT) -->
      <div class="quick-actions vertical-actions">
        <h3>Quick Actions</h3>

        <a href="/Final_year/admin_side/jobs/dashboard.php" class="action-btn large-action">
          💼 Manage Jobs
        </a>

        <a href="/Final_year/admin_side/jobs/dashboard.php" class="action-btn large-action">
          📋 View Applications
        </a>

        <a href="/Final_year/UHab/admin/users.php" class="action-btn large-action">
          👥 Manage Students
        </a>

        <a href="/Final_year/admin_side/feedback/feedback.php" class="action-btn large-action">
          💬 View Feedback
        </a>
      </div>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
  }
</script>



<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var calendarEl = document.getElementById('adminCalendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    height: 'auto',

    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },

   

    eventClick: function(info) {
      alert('Event: ' + info.event.title);
    }
  });

  calendar.render();
});
</script>

</body>
</html>
