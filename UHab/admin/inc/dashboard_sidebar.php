<?php
// Determine the correct base path based on the current file location
$current_dir = dirname($_SERVER['SCRIPT_FILENAME']);
$is_in_admin_root = strpos($current_dir, 'UHab/admin') !== false && !strpos($current_dir, 'admin_management');
$is_in_admin_management = strpos($current_dir, 'admin_management') !== false;
$is_in_admin_side = strpos($current_dir, 'admin_side') !== false;

// Set base path for links
if ($is_in_admin_root) {
    $base_path = '';
} elseif ($is_in_admin_management) {
    $base_path = '../';
} elseif ($is_in_admin_side) {
    $base_path = '../../UHab/admin/';
} else {
    $base_path = '../../UHab/admin/';
}

// Get current page
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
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
}

@media (max-width: 768px) {
  .sidebar {
    margin-left: -250px;
  }
  
  .sidebar.active {
    margin-left: 0;
  }
  
  .main-content {
    margin-left: 0;
    width: 100%;
  }
  
  .sidebar-toggle {
    display: block;
  }
}
</style>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <h4>Admin Panel</h4>
  </div>
  <ul class="nav-menu">
    <?php if (isScheduleManager() && !isSuperAdmin()): ?>
      <!-- Schedule Manager: Only Class Schedule and Logout -->
      <li><a href="/Final_year/admin_side/class_schedule/dashboard.php" <?php echo (strpos($current_dir, 'class_schedule') !== false) ? 'class="active"' : ''; ?>>
        <span class="nav-icon">📅</span>
        Class Schedule
      </a></li>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php elseif (isEventManager() && !isSuperAdmin()): ?>
      <!-- Event Manager: Only Events and Logout -->
      <li><a href="/Final_year/admin_side/events/dynamic_calendar.php" <?php echo (strpos($current_dir, 'events') !== false) ? 'class="active"' : ''; ?>>
        <span class="nav-icon">📅</span>
        Events
      </a></li>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php elseif (isContestManager() && !isSuperAdmin()): ?>
      <!-- Contest Manager: Only Contests and Logout -->
      <li><a href="/Final_year/admin_side/contests/display.php" <?php echo (strpos($current_dir, 'contests') !== false) ? 'class="active"' : ''; ?>>
        <span class="nav-icon">🏆</span>
        Contests
      </a></li>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php elseif (isPollManager() && !isSuperAdmin()): ?>
      <!-- Poll Manager: Only Poll and Logout -->
      <li><a href="/Final_year/admin_side/Poll/poll.php" <?php echo (strpos($current_dir, 'Poll') !== false) ? 'class="active"' : ''; ?>>
        <span class="nav-icon">📚</span>
        Make Poll
      </a></li>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php else: ?>
      <!-- Full Menu for SuperAdmin and Other Roles -->
      <li><a href="/Final_year/UHab/admin/dashboard.php" <?php echo ($current_page == 'dashboard.php') ? 'class="active"' : ''; ?>>
        <span class="nav-icon">🏠</span>
        Dashboard
      </a></li>
      <?php if (isSuperAdmin()): ?>
      <li><a href="/Final_year/UHab/admin/users.php" <?php echo ($current_page == 'users.php') ? 'class="active"' : ''; ?>>
        <span class="nav-icon">👥</span>
        Students
      </a></li>
      <li><a href="/Final_year/UHab/admin/admin_management/index.php" <?php echo (strpos($current_dir, 'admin_management') !== false) ? 'class="active"' : ''; ?>>
        <span class="nav-icon">👨‍💼</span>
        Admin Management
      </a></li>
      <?php endif; ?>
      <?php if (isSuperAdmin() || isEmployeeAdmin() || isJobManager()): ?>
      <li><a href="/Final_year/admin_side/jobs/dashboard.php" <?php echo (strpos($current_dir, 'jobs') !== false) ? 'class="active"' : ''; ?>>
          <span class="nav-icon">💼</span>
          Job & Applications Management
      </a></li>
      <?php endif; ?>
      <?php if (isSuperAdmin() || isUniversityStaff() || isScheduleManager()): ?>
      <li><a href="/Final_year/admin_side/class_schedule/dashboard.php" <?php echo (strpos($current_dir, 'class_schedule') !== false) ? 'class="active"' : ''; ?>>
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
      <li><a href="/Final_year/admin_side/Poll/poll.php">
        <span class="nav-icon">📚</span>
        Make Poll
      </a></li>
      <li><a href="/Final_year/admin_side/settings.php">
        <span class="nav-icon">⚙️</span>
        Settings
      </a></li>
      <?php else: ?>
        <?php if (isEventManager()): ?>
        <li><a href="/Final_year/admin_side/events/dynamic_calendar.php">
          <span class="nav-icon">📅</span>
          Events
        </a></li>
        <?php endif; ?>
        <?php if (isContestManager()): ?>
        <li><a href="/Final_year/admin_side/contests/display.php">
          <span class="nav-icon">🏆</span>
          Contests
        </a></li>
        <?php endif; ?>
        <?php if (isPollManager()): ?>
        <li><a href="/Final_year/admin_side/Poll/poll.php">
          <span class="nav-icon">📚</span>
          Make Poll
        </a></li>
        <?php endif; ?>
      <?php endif; ?>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php endif; ?>
  </ul>
</div>

<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('active');
}
</script>

