<?php
// Only start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../../UHab/student/base.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniVerse - Student Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style_new.css">
</head>
<body>

<header class="header">
  <div class="logo-title">
    <img src="../../UHab/student/imaages/logo.png" alt="UniVerse Logo" class="logo">
    <span class="title">UniVerse</span>
  </div>

  <nav class="navbar" aria-label="Main Navigation">
    <a href="../../UHab/student/base.php">Home</a>
    <a href="../events/events.php">Events</a>
    <a href="../feedback/feedback.php">Feedback</a>
    <a href="../jobs/dashboard.php">Jobs</a>
    <a href="../class_schedule/dashboard.php">Class Schedule</a>
    <a href="contest.php">Contest</a>
    <form action="../logout.php" method="POST" style="margin-left: auto;">
      <button type="submit" class="logout-btn">Logout</button>
    </form>
  </nav>
</header>

<main>
  <!-- Welcome Section -->
  <section class="welcome-section">
    <div class="welcome-content">
      <h1>Welcome to <span class="highlight">UniVerse</span></h1>
      <p>Your Gateway to Academic Excellence and Professional Growth</p>
    </div>
    <div class="welcome-images">
      <div class="welcome-img-wrapper">
        <img src="../../UHab/student/imaages/prize.jpg" alt="Achievement" class="welcome-img">
      </div>
      <div class="welcome-img-wrapper">
        <img src="../../UHab/student/imaages/people.jpg" alt="Campus Life" class="welcome-img">
      </div>
    </div>
  </section>

  <!-- Quick Access Cards -->
  <section class="quick-access">
    <h2>Quick Access</h2>
    <div class="card-grid">
      <div class="quick-card">
        <div class="card-img-wrapper">
          <img src="../../UHab/student/imaages/Extra.jpg" alt="Schedule" class="card-img">
        </div>
        <div class="card-content">
          <h3>Class Schedule</h3>
          <p>View and manage your class schedules</p>
          <a href="../class_schedule/dashboard.php" class="card-btn">View Schedule</a>
        </div>
      </div>
      <div class="quick-card">
        <div class="card-img-wrapper">
          <img src="../../UHab/student/imaages/picnic.jpg" alt="Events" class="card-img">
        </div>
        <div class="card-content">
          <h3>Events</h3>
          <p>Upcoming events and activities</p>
          <a href="../events/events.php" class="card-btn">Browse Events</a>
        </div>
      </div>
      <div class="quick-card">
        <div class="card-img-wrapper">
          <img src="../../UHab/student/imaages/labw.jpg" alt="Jobs" class="card-img">
        </div>
        <div class="card-content">
          <h3>Job Portal</h3>
          <p>Find job opportunities and internships</p>
          <a href="../jobs/dashboard.php" class="card-btn">Explore Jobs</a>
        </div>
      </div>
    </div>
  </section>
  <!-- Key Features Section -->
  <section class="features">
    <h2 class="features-heading">Our Key Features</h2>
    <div class="features-grid">
      <div class="feature-box">
        <h3>01</h3>
        <h4>Job Facility</h4>
        <p>Available for all students based on merit</p>
      </div>
      <div class="feature-box">
        <h3>02</h3>
        <h4>Skilled Lecturers</h4>
        <p>Experienced teachers from various fields</p>
      </div>
      <div class="feature-box">
        <h3>03</h3>
        <h4>Book Library Facility</h4>
        <p>All subjects books accessible anytime</p>
      </div>
      <div class="feature-box">
        <h3>04</h3>
        <h4>Affordable Price</h4>
        <p>Flexible and affordable tuition fees</p>
      </div>
    </div>
  </section>

  <!-- Campus and Features Section -->
  <section class="campus-section">
    <div class="campus-content">
      <div class="campus-text">
        <h2>Campus Overview</h2>
        <p>Discover our state-of-the-art facilities and resources available for students.</p>
        <div class="campus-features">
          <div class="feature-item">
            <span class="feature-icon">📚</span>
            <span>Modern Library</span>
          </div>
          <div class="feature-item">
            <span class="feature-icon">💻</span>
            <span>Computer Labs</span>
          </div>
          <div class="feature-item">
            <span class="feature-icon">🏃</span>
            <span>Sports Facilities</span>
          </div>
        </div>
      </div>
      <div class="campus-map">
        <img src="../../UHab/student/imaages/map.jpg" alt="Campus Map" class="map-img">
      </div>
    </div>
  </section>

  
</main>
</body>
</html>
