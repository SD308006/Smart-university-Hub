<?php
require('../../admin_side/events/db_connect.php');  // Adjust path

date_default_timezone_set('Asia/Dhaka'); // টাইমজোন ঠিক রাখার জন্য

// Color map for categories
$color_map = [
    'holiday'  => '#ff6b6b',
    'contest'  => '#4d79ff',
    'cultural_and_social'  => '#3ba85fff',
    'academic' => '#ffb84d',
    'other'    => '#75b7c0'
];

// আজকের দিন (টাইম অংশ বাদ দিয়ে)
$today = new DateTime('today');

// গত মাসের প্রথম দিন ও শেষ দিন
$prev_month_start = (clone $today)->modify('first day of last month')->format('Y-m-d');
$prev_month_end = (clone $today)->modify('last day of last month')->format('Y-m-d');

// এই মাসের প্রথম দিন ও শেষ দিন
$current_month_start = (clone $today)->modify('first day of this month')->format('Y-m-d');
$current_month_end = (clone $today)->modify('last day of this month')->format('Y-m-d');

// পরের মাসের প্রথম দিন ও শেষ দিন
$next_month_start = (clone $today)->modify('first day of next month')->format('Y-m-d');
$next_month_end = (clone $today)->modify('last day of next month')->format('Y-m-d');

// SQL: গত, এই ও পরের মাসের ইভেন্ট নিয়ে আসো
$sql = "SELECT event_id, title, description, location, category, start, end, created_at 
        FROM events 
        WHERE (start BETWEEN '$prev_month_start' AND '$prev_month_end') 
           OR (start BETWEEN '$current_month_start' AND '$current_month_end')
           OR (start BETWEEN '$next_month_start' AND '$next_month_end')
        ORDER BY start ASC";

$res = $conn->query($sql);

$events_by_category = [];

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $cat = strtolower($row['category']) ?: 'other';

        if (!isset($events_by_category[$cat])) {
            $events_by_category[$cat] = [];
        }

        // নতুন ইভেন্ট চেক (তোমার জন্য দরকার হলে)
        $created_at = !empty($row['created_at']) ? new DateTime($row['created_at']) : null;
        $isNew = false;
        if ($created_at) {
            $interval = $today->diff($created_at);
            $isNew = ($interval->days < 3);
        }

        $row['isNew'] = $isNew;
        $events_by_category[$cat][] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Student Events</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    
    .status-badge {
      padding: 3px 8px;
      border-radius: 4px;
      color: white;
      font-size: 0.9em;
      margin-left: 10px;
      vertical-align: middle;
    }
   
  </style>
</head>
<body>

<h1> Events list</h1>

<div class="search-container">
  <input type="text" id="search_input" placeholder="Search events by title, description or category...">
</div>

<?php if (!empty($events_by_category)): ?>
  <div class="category-container" id="categories_container">
  <?php
    $status_colors = [
      'Upcoming' => '#3498db', // blue
      'Ongoing'  => '#27ae60', // green
      'Passed'   => '#7f8c8d'  // gray
    ];
    foreach ($events_by_category as $category => $events):
      $color = $color_map[$category] ?? $color_map['other'];
  ?>
    <div class="category-box" data-category="<?= htmlspecialchars($category) ?>" style="border-top: 5px solid <?= htmlspecialchars($color) ?>;">
      <div class="category-title" style="background-color: <?= htmlspecialchars($color) ?>;">
        <?= ucfirst(htmlspecialchars($category)) ?>
      </div>
      <ul class="event-list">
        <?php foreach ($events as $event):
            // শুধুমাত্র তারিখ হিসাবে তুলনা
            $event_start_date = (new DateTime($event['start']))->format('Y-m-d');
            $event_end_date = (new DateTime($event['end']))->format('Y-m-d');
            $today_date = $today->format('Y-m-d');

            if ($today_date < $event_start_date) {
                $status = "Upcoming";
            } elseif ($today_date >= $event_start_date && $today_date <= $event_end_date) {
                $status = "Ongoing";
            } else {
                $status = "Passed";
            }
            $badge_color = $status_colors[$status];
        ?>
          <li class="event-item" 
              tabindex="0"
              role="button"
              aria-pressed="false"
              data-id="<?= $event['event_id'] ?>"
              data-title="<?= htmlspecialchars($event['title'], ENT_QUOTES) ?>" 
              data-desc="<?= htmlspecialchars($event['description'], ENT_QUOTES) ?>"
              data-location="<?= htmlspecialchars($event['location'], ENT_QUOTES) ?>"
              data-category="<?= htmlspecialchars($event['category'], ENT_QUOTES) ?>"
              data-start="<?= htmlspecialchars($event['start']) ?>"
              data-end="<?= htmlspecialchars($event['end']) ?>"
              style="border-color: <?= htmlspecialchars($color) ?>;">
            <strong><?= htmlspecialchars($event['title']) ?></strong>
            <span class="event-date">(<?= date('M d, Y', strtotime($event['start'])) ?> - <?= date('M d, Y', strtotime($event['end'])) ?>)</span>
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

<a href="../reg_student/access.php" class="back-link">← Back to Home</a>

<div style="text-align:center; margin: 30px 0;">
  <a href="calendar_view.php" class="back-link" style="background:#4CAF50;">See More (Calendar View)</a>
</div>

<!-- Modal -->
<div id="event_modal" role="dialog" aria-modal="true" aria-labelledby="modal_title" aria-describedby="modal_desc">
  <div class="modal-content">
    <button class="close-btn" id="modal_close" aria-label="Close modal">&times;</button>
    <h2 id="modal_title"></h2>
    <p><span class="modal-label">Category:</span> <span id="modal_category"></span></p>
    <p><span class="modal-label">Location:</span> <span id="modal_location"></span></p>
    <p><span class="modal-label">Start Date:</span> <span id="modal_start"></span></p>
    <p><span class="modal-label">End Date:</span> <span id="modal_end"></span></p>
    <p id="modal_desc"></p>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search_input');
    const categoriesContainer = document.getElementById('categories_container');
    const noResultsMessage = document.getElementById('no_results_message');

    searchInput.addEventListener('input', function() {
      const query = this.value.trim().toLowerCase();

      let anyCategoryVisible = false;

      Array.from(categoriesContainer.children).forEach(categoryBox => {
        const categoryName = categoryBox.dataset.category.toLowerCase();
        let anyEventVisible = false;

        // Check each event in this category
        const events = categoryBox.querySelectorAll('.event-item');
        events.forEach(event => {
          const title = event.getAttribute('data-title').toLowerCase();
          const desc = event.getAttribute('data-desc').toLowerCase();
          const category = event.getAttribute('data-category').toLowerCase();

          const matches = !query 
            || title.includes(query) 
            || desc.includes(query) 
            || category.includes(query);

          event.style.display = matches ? '' : 'none';

          if (matches) anyEventVisible = true;
        });

        // Also show category if the category name itself matches the query
        if (!anyEventVisible && categoryName.includes(query)) {
          anyEventVisible = true;
          // Show all events in that category
          events.forEach(ev => ev.style.display = '');
        }

        categoryBox.style.display = anyEventVisible ? '' : 'none';

        if (anyEventVisible) anyCategoryVisible = true;
      });

      noResultsMessage.style.display = anyCategoryVisible ? 'none' : '';
    });

    // Modal elements
    const modal = document.getElementById('event_modal');
    const modalCloseBtn = document.getElementById('modal_close');
    const modalTitle = document.getElementById('modal_title');
    const modalCategory = document.getElementById('modal_category');
    const modalLocation = document.getElementById('modal_location');
    const modalStart = document.getElementById('modal_start');
    const modalEnd = document.getElementById('modal_end');
    const modalDesc = document.getElementById('modal_desc');

    // Function to open modal with event details
    function openModal(event) {
      modalTitle.textContent = event.getAttribute('data-title');

      const location = event.getAttribute('data-location').trim();
      modalLocation.textContent = location ? location : 'No location available';

      modalCategory.textContent = event.getAttribute('data-category');

      modalStart.textContent = new Date(event.getAttribute('data-start')).toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });
      modalEnd.textContent = new Date(event.getAttribute('data-end')).toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });

      const description = event.getAttribute('data-desc').trim();
      modalDesc.textContent = description ? description : 'No description available.';

      modal.classList.add('active');
      modal.setAttribute('aria-hidden', 'false');
      modalCloseBtn.focus();
    }

    // Close modal function
    function closeModal() {
      modal.classList.remove('active');
      modal.setAttribute('aria-hidden', 'true');
    }

    // Event delegation for click on events
    categoriesContainer.addEventListener('click', function(e) {
      const target = e.target.closest('.event-item');
      if (target) {
        openModal(target);
      }
    });

    // Keyboard accessibility for modal open
    categoriesContainer.addEventListener('keydown', function(e) {
      if ((e.key === 'Enter' || e.key === ' ') && e.target.classList.contains('event-item')) {
        e.preventDefault();
        openModal(e.target);
      }
    });

    modalCloseBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function(e) {
      if (e.target === modal) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && modal.classList.contains('active')) {
        closeModal();
      }
    });
  });
</script>

</body>
</html>
