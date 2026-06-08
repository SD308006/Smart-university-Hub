<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

require('db.php');

// get logged-in student info
$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("SELECT email FROM user_cred WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($email);
$stmt->fetch();
$stmt->close();

// fetch feedback history
$stmt = $conn->prepare(
    "SELECT subject, message, submitted_at 
     FROM feedback 
     WHERE email = ?
     ORDER BY submitted_at DESC"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Feedback History</title>
  <link rel="stylesheet" href="styles.css">

  <!-- CSS -->
    <link rel="stylesheet" href="stdpr.css">
    <!--<link rel="stylesheet" href="stdpr-images.css">-->

    <!-- Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="feedback-page">

<!-- BACK BUTTON -->
        <a href="../feedback/feedback.php" class="stdpr-back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
  <div class="feedback-container">

    <h2 style="text-align:center; margin-bottom:30px;">
      My Feedback History
    </h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="feedback-card">
                <h4><?= htmlspecialchars($row['subject']) ?></h4>
                <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                <small>
                  Submitted on: <?= date("d M Y, h:i A", strtotime($row['submitted_at'])) ?>
                </small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;">No feedback submitted yet.</p>
    <?php endif; ?>

  </div>
</div>

</body>
</html>
