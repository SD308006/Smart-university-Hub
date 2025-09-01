<?php
// Start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../../UHab/student/base.php');
    exit;
}


$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? '';
    $email = $_POST["email"] ?? '';
    $subject = $_POST["subject"] ?? '';
    $message = $_POST["message"] ?? '';

    $conn = new mysqli("localhost", "root", "", "university_hub");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    $submitted = true;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Feedback</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="../reg_student/style_new.css">
</head>
<body>

<header class="header">
  <div class="logo-title">
    <img src="../../UHab/student/imaages/logo.png" alt="UniVerse Logo" class="logo">
    <span class="title">UniVerse</span>
  </div>

  <nav class="navbar" aria-label="Main Navigation">
    <a href="../reg_student/access.php">Home</a>
    <a href="../events/events.php">Events</a>
    <a href="feedback.php" class="active">Feedback</a>
    <a href="../jobs/dashboard.php">Jobs</a>
    <a href="../class_schedule/dashboard.php">Class Schedule</a>
    <a href="../reg_student/contest.php">Contest</a>
    <form action="../logout.php" method="POST" style="margin-left: auto;">
      <button type="submit" class="logout-btn">Logout</button>
    </form>
  </nav>
</header>

<div class="container">
    <div class="title">
      <h2>Student Feedback</h2>
    </div>
    <div class="feedback-wrapper">
      <!-- Left Info Box -->
      <div class="info-box">
        <h3>Contact Info</h3>
        <p>Email: northeastuniversity@gmail.edu.bd</p>
        <p>Phone: +123-456-7890</p>
        <p>Address: Sheik Ghat, Zithu Miyar Point, Sylhet, BD</p>
      </div>

      <!-- Right Feedback Form -->
      <div class="form-box">
        <h3>Give Your Feedback</h3>
        
        <form action="feedback.php" method="POST">
          <div class="form-group">
              <input type="text" name="subject" placeholder="Subject" required>
          </div>
          <div class="form-group">
              <textarea name="message" placeholder="Write your message" required></textarea>
          </div>
          <button type="submit" class="submit-btn">Send Feedback</button>
      </form>

      </div>
    </div>
  </div>

  <?php if ($submitted): ?>
    <div class="popup">Submitted Successfully</div>
  <?php endif; ?>


</body>
</html>
