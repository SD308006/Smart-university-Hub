<?php
require('../../admin_side/events/db_connect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

require('../student/header.php');

// Get month from query
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

$sql = "SELECT event_id, title, description, location, category, start, end, department, batch
        FROM events 
        WHERE end < CURDATE() AND DATE_FORMAT(end, '%Y-%m') = ?
        ORDER BY start ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $month);
$stmt->execute();
$res = $stmt->get_result();

$events = [];
while ($row = $res->fetch_assoc()) {
    $events[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Expired Events</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="../student/style.css">
  <link rel="stylesheet" href="../css/command.css">

  <style>
    body{
      font-family: "Poppins", sans-serif;
      background: #e5f8f4ef;
    }

    .container{
      max-width: 1100px;
    }

    h2{
      font-weight: 900;
      color: #1f2a44;
      margin-top: 10px;
    }

    #monthPicker{
      padding: 12px 16px;
      border-radius: 14px;
      border: 1px solid #e5e7eb;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .btn-primary{
      border-radius: 14px;
      padding: 12px 18px;
      font-weight: 900;
      background: linear-gradient(135deg, #6366f1, #4f46e5);
      border: none;
    }

    .card{
      border-radius: 20px;
      border: none;
      box-shadow: 0 20px 60px rgba(0,0,0,0.08);
    }

    .card-body{
      padding: 22px;
    }

    .card-title{
      font-weight: 900;
      font-size: 1.2rem;
      color: #1f2a44;
    }

    .card-text{
      color: #4b5563;
    }

    .event-meta{
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin: 10px 0;
    }

    .event-meta span{
      background: #fff;
      padding: 8px 10px;
      border-radius: 12px;
      border: 1px solid #e5e7eb;
      font-size: 0.9rem;
    }

    .btn-success{
      border-radius: 14px;
      padding: 12px 16px;
      font-weight: 900;
      background: linear-gradient(135deg, #22c55e, #16a34a);
      border: none;
    }

    .modal-content{
      border-radius: 20px;
    }

    .modal-header{
      background: linear-gradient(135deg, #6366f1, #4f46e5);
      color: #fff;
      border-bottom: none;
    }

    .modal-body{
      padding: 24px;
    }

    .form-control{
      border-radius: 14px;
    }

    .star-rating{
      display: flex;
      gap: 8px;
    }

  .star {
  font-size: 28px;
  cursor: pointer;
  color: #cbd5e1;
  transition: 0.2s;
  z-index: 10;           /* ensures above modal shadow */
  position: relative;     /* needed for z-index to work */
}

.star.active {
  color: #ff5507 !important;  /* force active color */
}


   /* ================= BACK BUTTON ================= */
.back-btn-container{
  text-align: center;
  margin: 40px 0 60px;
}

.back-btn{
  display: inline-block;
  padding: 14px 26px;
  border-radius: 999px;
  font-weight: 900;
  letter-spacing: 0.4px;
  color: #fff;
  background: linear-gradient(135deg, #6366f1, #4f46e5);
  border: none;
  box-shadow: 0 18px 45px rgba(79,70,229,0.35);
  transition: all 0.35s ease;
}

.back-btn:hover{
  transform: translateY(-3px);
  box-shadow: 0 24px 60px rgba(79,70,229,0.55);
}


    @media (max-width: 768px){
      .card-body{ padding: 18px; }
    }
  </style>
</head>
<body>
<div class="container mt-4">
  <h2 class="text-center">Expired Events (Month Wise)</h2>

  <!-- Month Selector -->
  <div class="text-center my-3">
    <input type="month" id="monthPicker" value="<?php echo $month; ?>">
    <button class="btn btn-primary" onclick="changeMonth()">Show</button>
  </div>

  <div class="row">
    <?php if(count($events) > 0): ?>
      <?php foreach($events as $event): ?>
        <div class="col-md-6">
          <div class="card mb-4">
            <div class="card-body">
              <h5 class="card-title"><?php echo $event['title']; ?></h5>
              <p class="card-text"><?php echo $event['description']; ?></p>

              <div class="event-meta">
                <span><strong>Category:</strong> <?php echo $event['category']; ?></span>
                <span><strong>Department:</strong> <?php echo strtoupper($event['department']); ?></span>
                <span><strong>Batch:</strong> <?php echo $event['batch']; ?></span>
              </div>

              <p class="date">
                <strong>Start:</strong> <?php echo $event['start']; ?>
                <strong>End:</strong> <?php echo $event['end']; ?>
              </p>

              <button class="btn btn-success" onclick="openFeedback(<?php echo $event['event_id']; ?>)">
                Give Rating & Feedback
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-info">No expired events found for this month.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Feedback & Rating</h5>

        <!-- ✔️ Correct Close Button -->
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>

      </div>
      <div class="modal-body">
        <input type="hidden" id="event_id">
        <div class="form-group">
            <label>Rating</label>
            <div class="star-rating">
                <span class="star" data-value="1">&#9733;</span>
                <span class="star" data-value="2">&#9733;</span>
                <span class="star" data-value="3">&#9733;</span>
                <span class="star" data-value="4">&#9733;</span>
                <span class="star" data-value="5">&#9733;</span>
            </div>
            <input type="hidden" id="rating" value="0">
        </div>

        <div class="form-group">
          <label>Feedback</label>
          <textarea id="comment" class="form-control"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" onclick="submitFeedback()">Submit</button>
      </div>
    </div>
  </div>
</div>


<div class="back-btn-container">
  <a href="events.php" class="back-btn">← Back to Event List</a>
</div>


<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

<script>

function changeMonth() {
  var month = document.getElementById('monthPicker').value;
  window.location.href = '?month=' + month;
}

function openFeedback(id) {
  document.getElementById('event_id').value = id;
  document.getElementById('rating').value = 0;
  resetStars();
  $('#feedbackModal').modal('show');
}

function resetStars() {
  document.querySelectorAll('.star').forEach(star => {
    star.classList.remove('active');
  });
}

function highlightStars(val) {
  resetStars();
  document.querySelectorAll('.star').forEach(star => {
    if (star.getAttribute('data-value') <= val) {
      star.classList.add('active');
    }
  });
}

// ⭐ STAR HANDLING ⭐
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.star').forEach(star => {

    star.addEventListener('mouseover', () => {
      let val = star.getAttribute('data-value');
      highlightStars(val);
    });

    star.addEventListener('mouseout', () => {
      let val = document.getElementById('rating').value;
      if(val == 0) resetStars();
      else highlightStars(val);
    });

    star.addEventListener('click', () => {
      let val = star.getAttribute('data-value');
      document.getElementById('rating').value = val;
      highlightStars(val);
    });

  });
});

function submitFeedback() {
  var event_id = document.getElementById('event_id').value;
  var rating = document.getElementById('rating').value;
  var comment = document.getElementById('comment').value;

  // validation
  if(rating == 0){
    alert("Please select a rating first.");
    return;
  }

  fetch('submit_rating.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      event_id: event_id,
      rating: rating,
      comment: comment
    })
  })
  .then(res => res.json())
  .then(data => {
    if(data.status == 'success'){
      alert('Feedback submitted');

      // reset only on success
      document.getElementById('comment').value = "";
      document.getElementById('rating').value = 0;
      resetStars();

      $('#feedbackModal').modal('hide');
    } else {
      alert(data.message);
      // ❌ DO NOT reset here
    }
  })
  .catch(err => {
    alert("Something went wrong. Please try again.");
    // ❌ DO NOT reset here either
  });
}


document.querySelector('.close').addEventListener('click', function() {
  $('#feedbackModal').modal('hide');
});

$('#feedbackModal').on('hidden.bs.modal', function () {
  document.getElementById('comment').value = "";
  document.getElementById('rating').value = 0;
  resetStars();
});


</script>


</body>
</html>
