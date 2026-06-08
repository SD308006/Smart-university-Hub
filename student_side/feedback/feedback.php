<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

// Include database connection
require('db.php');

$submitted = false;

// Fetch logged-in student info
$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("SELECT name, email FROM user_cred WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST["subject"] ?? '';
    $message = $_POST["message"] ?? '';

    $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    $stmt->execute();
    $stmt->close();

    $submitted = true;
}

$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Feedback</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../student/style.css">
  <link rel="stylesheet" href="../css/command.css">
  <link rel="stylesheet" href="styles.css">   <!-- feedback LAST -->



  <style>
    /* SPECIFIC BACK BUTTON FOR FEEDBACK PAGE */
  .feedback-page .stdpr-back-btn {
    position: fixed;          /* Stay on screen even with navbar */
    top: 20px;                /* Distance from top of viewport */
    left: 20px;               /* Distance from left of viewport */
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    text-decoration: none;
    color: #000;
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(0, 0, 0, 0.15);
    font-size: 16px;
    z-index: 9999;            /* Make sure it's above navbar */
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    transition: 0.3s ease;
}

  .feedback-page .stdpr-back-btn:hover {
    background: rgba(0, 0, 0, 0.85);
    color: #fff;
}



  </style>

</head>
<body>
<?php require('../student/header.php'); ?>
<!-- BACK BUTTON -->


          <a href="../student/access.php" class="stdpr-back-btn">&#8592;</a> <!-- back button -->




<div class="feedback-page">
  <div class="feedback-container">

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
        <a href="feedback_history.php" class="history-btn">View Feedback History</a>



      </div>
    </div>
  </div>
</div>


  <?php if ($submitted): ?>
    <div class="popup">Submitted Successfully</div>
  <?php endif; ?>


</body>
</html>
