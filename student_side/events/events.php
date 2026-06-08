<?php
require('../../admin_side/events/db_connect.php');  // Adjust path
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

require('../student/header.php');

date_default_timezone_set('Asia/Dhaka'); 

$today = new DateTime('today');

// Department filter
$deptFilter = isset($_GET['dept']) ? $_GET['dept'] : 'all';

$deptSql = '';
if ($deptFilter !== 'all') {
    $deptSql = "AND (department = '$deptFilter' OR department = 'all')";
}


$sql = "
SELECT *
FROM (
    SELECT 
        event_id, title, description, location, category, start, end, department,
        ROW_NUMBER() OVER (PARTITION BY category ORDER BY start ASC) AS rn
    FROM events
    WHERE end >= CURDATE()
    $deptSql
) t
WHERE rn <= 2
ORDER BY category, start ASC
";


$res = $conn->query($sql);

$events_by_category = [];
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $cat = strtolower($row['category']) ?: 'other';
        if (!isset($events_by_category[$cat])) {
            $events_by_category[$cat] = [];
        }
        $events_by_category[$cat][] = $row;
    }
}

$color_map = [
  'holiday' => '#ff6b6b',
  'contest' => '#4d79ff',
  'cultural_and_social' => '#00b894',
  'academic' => '#f7b731',
  'other' => '#6c5ce7',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Events</title>
  <link rel="stylesheet" href="../student/style.css">
  <link rel="stylesheet" href="../css/command.css">
  <link rel="stylesheet" href="event_design.css">
  


</head>
<body>

<h1>Events List</h1>

<div class="top-actions">
  <div class="search-container">
    <input type="text" id="search_input" placeholder="Search events by title, description or category...">
  </div>

  <div class="filter-container">
    <select id="department_filter" onchange="filterDept()">
      <option value="all" <?= $deptFilter === 'all' ? 'selected' : '' ?>>All Departments</option>
      <option value="CSE" <?= $deptFilter === 'CSE' ? 'selected' : '' ?>>CSE</option>
      <option value="LLB" <?= $deptFilter === 'LLB' ? 'selected' : '' ?>>LLB</option>
      <option value="BBA" <?= $deptFilter === 'BBA' ? 'selected' : '' ?>>BBA</option>
      <option value="ENG" <?= $deptFilter === 'ENG' ? 'selected' : '' ?>>ENG</option>
    </select>
  </div>
</div>

<!-- Modal -->
<div id="event_modal" role="dialog" aria-modal="true">
  <div class="modal-content">
    <button class="close-btn" id="modal_close" aria-label="Close modal">&times;</button>

    <h2 id="modal_title"><p style="color:#6b7280; font-weight:600;">
      Your feedback helps us improve future events ✨
    </p>
    </h2>

    <p><span class="modal-label">Category:</span> <span id="modal_category"></span></p>
    <p><span class="modal-label">Location:</span> <span id="modal_location"></span></p>
    <p><span class="modal-label">Start Date:</span> <span id="modal_start"></span></p>
    <p><span class="modal-label">End Date:</span> <span id="modal_end"></span></p>
    <p id="modal_desc"></p>

    <hr>

    <!-- Rating -->
    <div class="rating-section">
      <h3>Your Opinion Matters</h3>

      <div class="stars">
        <span class="star" data-value="1">★</span>
        <span class="star" data-value="2">★</span>
        <span class="star" data-value="3">★</span>
        <span class="star" data-value="4">★</span>
        <span class="star" data-value="5">★</span>
      </div>

      <textarea id="rating_comment" placeholder="Write your feedback (optional)"></textarea>
      <button id="submit_rating">Submit Rating</button>
    </div>

  </div>
</div>

<?php if (!empty($events_by_category)): ?>
  <div class="category-container" id="categories_container">
  <?php
    foreach ($events_by_category as $category => $events):
      $color = $color_map[$category] ?? $color_map['other'];
  ?>
    <div class="category-box" data-category="<?= htmlspecialchars($category) ?>" style="border-top: 5px solid <?= htmlspecialchars($color) ?>;">
      <div class="category-title" style="background-color: <?= htmlspecialchars($color) ?>;">
        <?= ucfirst(htmlspecialchars($category)) ?>
      </div>
      <ul class="event-list">
        <?php foreach ($events as $event):
          $event_start_date = (new DateTime($event['start']))->format('Y-m-d');
          $event_end_date = (new DateTime($event['end']))->format('Y-m-d');
          $today_date = $today->format('Y-m-d');

          if ($today_date < $event_start_date) {
              $status = "Upcoming";
              $badge_color = '#3498db';
          } elseif ($today_date >= $event_start_date && $today_date <= $event_end_date) {
              $status = "Ongoing";
              $badge_color = '#27ae60';
          } else {
              $status = "Passed";
              $badge_color = '#7f8c8d';
          }
        ?>
          <li class="event-item" tabindex="0"
              data-id="<?= $event['event_id'] ?>"
              data-status="<?= $status ?>"
              data-title="<?= htmlspecialchars($event['title'], ENT_QUOTES) ?>"
              data-desc="<?= htmlspecialchars($event['description'], ENT_QUOTES) ?>"
              data-location="<?= htmlspecialchars($event['location'], ENT_QUOTES) ?>"
              data-category="<?= htmlspecialchars($event['category'], ENT_QUOTES) ?>"
              data-start="<?= htmlspecialchars($event['start']) ?>"
              data-end="<?= htmlspecialchars($event['end']) ?>"
              style="border-color: <?= htmlspecialchars($color) ?>;">
            <div>
              <strong><?= htmlspecialchars($event['title']) ?></strong><br>
              <span class="event-date"><?= date('M d, Y', strtotime($event['start'])) ?> - <?= date('M d, Y', strtotime($event['end'])) ?></span>
            </div>
            <span class="status-badge" style="background-color: <?= $badge_color ?>;"><?= $status ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
  </div>
<?php else: ?>
  <p style="text-align:center; color:#777;">No upcoming events found.</p>
<?php endif; ?>

<p class="no-results" id="no_results_message" style="display:none;">No events match your search.</p>




<div class="calendar-cta">
  <a href="calendar_view.php" class="calendar-btn">
    📅 View Full Calendar
    <span>All events in one place</span>
  </a>
</div>

<!-- NEW BUTTON FOR EXPIRED EVENTS -->
<div class="calendar-cta">
  <a href="expired_events.php" class="calendar-btn" style="background: linear-gradient(135deg, #ef4444, #b91c1c);">
    🕒 View Expired Events
    <span>Month wise + Rating & Feedback</span>
  </a>
</div>




<script>
  function filterDept() {
    const dept = document.getElementById('department_filter').value;
    window.location.href = '?dept=' + dept;
  }

  let selectedRating = 0;
const modal = document.getElementById('event_modal');

function closeModal() {
  modal.classList.remove('active');
}

// reset rating stars
function resetRating() {
  selectedRating = 0;
  document.getElementById('rating_comment').value = "";
  document.querySelectorAll('.star').forEach(s => s.classList.remove('active'));
}

document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('search_input');
  const categoriesContainer = document.getElementById('categories_container');
  const noResultsMessage = document.getElementById('no_results_message');

  const modalCloseBtn = document.getElementById('modal_close');
  const modalTitle = document.getElementById('modal_title');
  const modalCategory = document.getElementById('modal_category');
  const modalLocation = document.getElementById('modal_location');
  const modalStart = document.getElementById('modal_start');
  const modalEnd = document.getElementById('modal_end');
  const modalDesc = document.getElementById('modal_desc');

  searchInput.addEventListener('input', function() {
    const query = this.value.trim().toLowerCase();
    let anyCategoryVisible = false;

    Array.from(categoriesContainer.children).forEach(categoryBox => {
      const categoryName = categoryBox.dataset.category.toLowerCase();
      let anyEventVisible = false;

      const events = categoryBox.querySelectorAll('.event-item');
      events.forEach(event => {
        const title = event.getAttribute('data-title').toLowerCase();
        const desc = event.getAttribute('data-desc').toLowerCase();
        const category = event.getAttribute('data-category').toLowerCase();

        const matches = !query || title.includes(query) || desc.includes(query) || category.includes(query);

        event.style.display = matches ? '' : 'none';
        if (matches) anyEventVisible = true;
      });

      if (!anyEventVisible && categoryName.includes(query)) {
        anyEventVisible = true;
        events.forEach(ev => ev.style.display = '');
      }

      categoryBox.style.display = anyEventVisible ? '' : 'none';

      // ✔ Corrected line
      if (anyEventVisible) anyCategoryVisible = true;
    });

    noResultsMessage.style.display = anyCategoryVisible ? 'none' : '';
  });

  function openModal(event) {
    modalTitle.textContent = event.getAttribute('data-title');

    // Set event_id in modal
    modal.setAttribute('data-event-id', event.getAttribute('data-id'));

    const location = event.getAttribute('data-location').trim();
    modalLocation.textContent = location ? location : 'No location available';

    modalCategory.textContent = event.getAttribute('data-category');

    modalStart.textContent = new Date(event.getAttribute('data-start')).toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });
    modalEnd.textContent = new Date(event.getAttribute('data-end')).toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });

    const description = event.getAttribute('data-desc').trim();
    modalDesc.textContent = description ? description : 'No description available.';

    const status = event.getAttribute('data-status');
    const ratingSection = document.querySelector('.rating-section');
    const stars = document.querySelector('.stars');
    const submitBtn = document.getElementById('submit_rating');

    // Upcoming → NO rating
    if (status === 'Upcoming') {
      stars.style.display = 'none';
      submitBtn.textContent = 'Submit Suggestion';
      selectedRating = 0; // no rating
    } else {
      stars.style.display = 'block';
      submitBtn.textContent = 'Submit Rating';
    }


    // reset rating each time modal opens
    resetRating();
      // inside openModal()
    fetch('get_rating.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({event_id: event.getAttribute('data-id')})
    })
    .then(res => res.json())
    .then(data => {
      if(data.status == 'success' && data.rating) {
        selectedRating = data.rating;
        document.querySelectorAll('.star').forEach(s => s.classList.remove('active'));
        for(let i=0; i<selectedRating; i++){
          document.querySelectorAll('.star')[i].classList.add('active');
        }
        document.getElementById('rating_comment').value = data.comment;
      }
    });

    modal.classList.add('active');
    modalCloseBtn.focus();
  }

  categoriesContainer.addEventListener('click', function(e) {
    const target = e.target.closest('.event-item');
    if (target) openModal(target);
  });

  categoriesContainer.addEventListener('keydown', function(e) {
    if ((e.key === 'Enter' || e.key === ' ') && e.target.classList.contains('event-item')) {
      e.preventDefault();
      openModal(e.target);
    }
  });


  modalCloseBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', function(e) {
    if (e.target === modal) closeModal();
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal.classList.contains('active')) {
      closeModal();
    }
  });
});

document.querySelectorAll('.star').forEach(star => {
  star.addEventListener('click', function(){
    selectedRating = this.getAttribute('data-value');

    document.querySelectorAll('.star').forEach(s => s.classList.remove('active'));
    for(let i=0; i<selectedRating; i++){
      document.querySelectorAll('.star')[i].classList.add('active');
    }
  });
});

document.getElementById('submit_rating').addEventListener('click', function(){
  const eventId = modal.getAttribute('data-event-id');
  const comment = document.getElementById('rating_comment').value;

  const status = document.querySelector('.event-item[data-id="'+eventId+'"]').getAttribute('data-status');

  if(status !== 'Upcoming' && selectedRating == 0){
    alert("Please select a rating");
    return;
  }

  fetch('submit_rating.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
      event_id: eventId,
      rating: status === 'Upcoming' ? null : selectedRating,
      comment: comment
    })
  })
  .then(res => res.json())
  .then(data => {
    if(data.status == 'success'){
      alert("Feedback submitted!");
      closeModal();
    } else {
      alert(data.message);
    }
  });
});



</script>

</body>
</html>
