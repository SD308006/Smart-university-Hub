<?php
// Determine current page for active state
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Function to check if menu item should be active
function isActive($page) {
    global $current_page;
    return $current_page === $page ? 'active' : '';
}
?>
<?php

require('essentials.php');


?>
<style>

  
    /* ===== Sidebar Base ===== */
.sidebar{
  width:250px;
  height:100vh;
  background:#343a40;
  color:#fff;
  padding:20px 0;
  position:fixed;
  top:0;
  left:0;
  transition:all 0.3s ease;
  z-index:999;
}

/* Header */
.sidebar-header{
  padding:0 20px 20px;
  border-bottom:1px solid #495057;
  margin-bottom:20px;
}

.sidebar-header h4{
  margin:0;
  font-size:1.2rem;
  font-weight:600;
}

/* Menu */
.nav-menu{
  list-style:none;
  padding:0;
  margin:0;
}

.nav-menu li{
  margin-bottom:5px;
}

.nav-menu a{
  display:flex;
  align-items:center;
  padding:12px 20px;
  color:#adb5bd;
  text-decoration:none;
  border-radius:5px;
  margin:0 10px;
  transition:0.3s;
}

.nav-menu a:hover{
  background:#495057;
  color:#fff;
}

.nav-menu a.active{
  background:#007bff;
  color:#fff;
}

/* Icons */
.nav-icon{
  width:22px;
  margin-right:10px;
  text-align:center;
}

/* ===== Mobile Responsive ===== */
@media (max-width:768px){
  .sidebar{
    left:-260px;
  }

  .sidebar.show{
    left:0;
  }
}

</style>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <h4>Admin Panel</h4>
  </div>
  <ul class="nav-menu">
    <?php if (isEventManager() && !isSuperAdmin()): ?>
      <!-- Event Manager: Only Events and Logout -->
      <li><a href="/Final_year/admin_side/events/dynamic_calendar.php" class="<?php echo isActive('dynamic_calendar'); ?>">
        <span class="nav-icon">📅</span>
        Events
      </a></li>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php elseif (isContestManager() && !isSuperAdmin()): ?>
      <!-- Contest Manager: Only Contests and Logout -->
      <li><a href="/Final_year/admin_side/contests/display.php" class="<?php echo isActive('display'); ?>">
        <span class="nav-icon">🏆</span>
        Contests
      </a></li>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php elseif (isPollManager() && !isSuperAdmin()): ?>
      <!-- Poll Manager: Only Poll and Logout -->
      <li><a href="/Final_year/admin_side/Poll/poll.php" class="<?php echo isActive('poll'); ?>">
        <span class="nav-icon">📚</span>
        Make Poll
      </a></li>
      <li><a href="/Final_year/UHab/admin/logout.php">
        <span class="nav-icon">🚪</span>
        Logout
      </a></li>
    <?php else: ?>
      <!-- Full Menu for SuperAdmin and Other Roles -->
      <li><a href="/Final_year/UHab/admin/dashboard.php" class="<?php echo isActive('dashboard'); ?>">
        <span class="nav-icon">🏠</span>
        Dashboard
      </a></li>
      <?php if (isSuperAdmin()): ?>
      <li><a href="/Final_year/UHab/admin/users.php" class="<?php echo isActive('users'); ?>">
        <span class="nav-icon">👥</span>
        Students
      </a></li>
      <li><a href="/Final_year/UHab/admin/admin_management/index.php" class="<?php echo isActive('index'); ?>">
        <span class="nav-icon">👨‍💼</span>
        Admin Management
      </a></li>
      <?php endif; ?>
      <?php if (isSuperAdmin() || isEmployeeAdmin() || isJobManager()): ?>
      <li><a href="/Final_year/admin_side/jobs/dashboard.php" class="<?php echo isActive('dashboard') && strpos($_SERVER['REQUEST_URI'], '/jobs/') !== false ? 'active' : ''; ?>">
          <span class="nav-icon">💼</span>
          Job & Applications Management
      </a></li>
      <?php endif; ?>
      <?php if (isSuperAdmin() || isUniversityStaff() || isScheduleManager()): ?>
      <li><a href="/Final_year/admin_side/class_schedule/dashboard.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], '/class_schedule/') !== false ? 'active' : ''; ?>">
        <span class="nav-icon">📅</span>
        Class Schedule
      </a></li>
      <?php endif; ?>
      <?php if (isSuperAdmin()): ?>
      <li><a href="/Final_year/admin_side/feedback/feedback.php" class="<?php echo isActive('feedback'); ?>">
        <span class="nav-icon">💬</span>
        Feedback
      </a></li>
      <li><a href="/Final_year/admin_side/events/dynamic_calendar.php" class="<?php echo isActive('dynamic_calendar'); ?>">
        <span class="nav-icon">📅</span>
        Events
      </a></li>
      <li><a href="/Final_year/admin_side/contests/display.php" class="<?php echo isActive('display'); ?>">
        <span class="nav-icon">🏆</span>
        Contests
      </a></li>
      <li><a href="/Final_year/admin_side/Poll/poll.php" class="<?php echo isActive('poll'); ?>">
        <span class="nav-icon">📚</span>
        Make Poll
      </a></li>
      
      <?php else: ?>
        <?php if (isEventManager()): ?>
        <li><a href="/Final_year/admin_side/events/dynamic_calendar.php" class="<?php echo isActive('dynamic_calendar'); ?>">
          <span class="nav-icon">📅</span>
          Events
        </a></li>
        <?php endif; ?>
        <?php if (isContestManager()): ?>
        <li><a href="/Final_year/admin_side/contests/display.php" class="<?php echo isActive('display'); ?>">
          <span class="nav-icon">🏆</span>
          Contests
        </a></li>
        <?php endif; ?>
        <?php if (isPollManager()): ?>
        <li><a href="/Final_year/admin_side/Poll/poll.php" class="<?php echo isActive('poll'); ?>">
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
// Sidebar toggle functionality
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  sidebar.classList.toggle('show');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = event.target.closest('.sidebar-toggle');

  if (!sidebar.contains(event.target) && !toggleBtn && window.innerWidth <= 768) {
    sidebar.classList.remove('show');
  }
});

// Handle window resize
window.addEventListener('resize', function() {
  const sidebar = document.getElementById('sidebar');
  if (window.innerWidth > 768) {
    sidebar.classList.remove('show');
  }
});
</script>