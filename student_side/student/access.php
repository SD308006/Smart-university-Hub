<?php
// Only start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: base.php');
    exit;
}

require("header.php");
// Check for due reminders and create notifications
require_once('../class_schedule/check_reminders.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniVerse - Student Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../student/style.css">
  <link rel="stylesheet" href="../css/command.css">
  <link rel="stylesheet" href="../reg_student/style_new.css">
</head>


<body>



<main>
  <!-- Welcome Section -->
  <section class="welcome-section">
    <div class="welcome-content">
      <h1>Welcome to <span class="highlight">UniVerse</span></h1>
      <p>Your Gateway to Academic Excellence and Professional Growth</p>
    </div>
    <div class="welcome-images">
      <div class="welcome-img-wrapper">
        <img src="../imaages/prize.jpg" alt="Achievement" class="welcome-img">
      </div>
      <div class="welcome-img-wrapper">
        <img src="../imaages/people.jpg" alt="Campus Life" class="welcome-img">
      </div>
    </div>
  </section>

  <!-- Quick Access Cards -->
  <section class="quick-access">
    <h2>Quick Access</h2>
    <div class="card-grid">
      <div class="quick-card">
        <div class="card-img-wrapper">
          <img src="../imaages/Extra.jpg" alt="Schedule" class="card-img">
        </div>
        <div class="card-content">
          <h3>Class Schedule</h3>
          <p>View and manage your class schedules</p>
          <a href="../class_schedule.php" class="card-btn">View Schedule</a>
        </div>
      </div>
      <div class="quick-card">
        <div class="card-img-wrapper">
          <img src="../imaages/picnic.jpg" alt="Events" class="card-img">
        </div>
        <div class="card-content">
          <h3>Events</h3>
          <p>Upcoming events and activities</p>
          <a href="../events/events.php" class="card-btn">Browse Events</a>
        </div>
      </div>
      <div class="quick-card">
        <div class="card-img-wrapper">
          <img src="../imaages/labw.jpg" alt="Jobs" class="card-img">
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
        <img src="../imaages/map.jpg" alt="Campus Map" class="map-img">
      </div>
    </div>
  </section>

  
</main>
<!-- UniBot Chatbot -->
<div id="unibot-chat">
  <div id="unibot-header">UniBot 🤖</div>
  <div id="unibot-body">
    <div id="unibot-messages"></div>
    <div id="unibot-input-area">
      <input type="text" id="unibot-input" placeholder="Ask me about classes, events, jobs..." />
      <button id="unibot-send">Send</button>
    </div>
  </div>
</div>























<script>
const unibotHeader = document.getElementById('unibot-header');
const unibotBody = document.getElementById('unibot-body');
const sendBtn = document.getElementById('unibot-send');
const inputField = document.getElementById('unibot-input');
const messagesDiv = document.getElementById('unibot-messages');

// Toggle chatbot
unibotHeader.addEventListener('click', () => {
  if (unibotBody.style.display === 'flex') {
    unibotBody.style.display = 'none';
  } else {
    unibotBody.style.display = 'flex';
  }
});

// Add message
function addMessage(text, sender='bot') {
  const msg = document.createElement('div');
  msg.classList.add('unibot-msg', sender);
  msg.textContent = text;
  messagesDiv.appendChild(msg);
  messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

// Send message
function sendMessage() {
  const msg = inputField.value.trim();
  if (!msg) return;
  
  addMessage(msg, 'user');
  inputField.value = '';

  // Call backend API
  fetch('http://127.0.0.1:5000/chat', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({message: msg})
  })
  .then(res => res.json())
  .then(data => {
    addMessage(data.reply, 'bot');
  })
  .catch(err => {
    addMessage("⚠️ UniBot is not responding.", 'bot');
  });
}

sendBtn.addEventListener('click', sendMessage);
inputField.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') sendMessage();
});
</script>

</body>
</html>
