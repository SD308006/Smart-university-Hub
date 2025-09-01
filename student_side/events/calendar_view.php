<?php
require('../../admin_side/events/db_connect.php');

// Fetch events from database
$sql = "SELECT event_id, title, description, start, end, category FROM events ORDER BY start ASC";
$res = $conn->query($sql);

$events = [];

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        // Assign default color based on category
        $categoryLower = strtolower($row['category']);
        $color = '#75b7c0'; // default color
        switch ($categoryLower) {
            case 'holiday': $color = '#ff6b6b'; break;
            case 'contest': $color = '#4d79ff'; break;
            case 'cultural_and_social': $color = '#3ba85fff'; break;
            case 'academic': $color = '#ffb84d'; break;
        }

        $events[] = [
            'event_id' => $row['event_id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'start' => $row['start'],
            'end' => $row['end'],
            'category' => $row['category'],
            'color' => $color,
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dynamic Event Calendar</title>

  <!-- FullCalendar CSS & JS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>

  <!-- Bootstrap CSS & JS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"/>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

  <style>
    body {
      padding: 20px;
      font-family: Arial, sans-serif;
      background: #bcd3e0ef;
    }
    h1 {
      text-align: center;
      color: #306094;
      margin-bottom: 30px;
    }
    #calendar {
      max-width: 900px;
      margin: 0 auto;
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .btn-container {
      max-width: 900px;
      margin: 20px auto;
      display: flex;
      justify-content: space-between;
    }
    /* Modal style overrides */
    .modal-header {
      background-color: #306094;
      color: white;
    }
    .modal-title {
      font-weight: 700;
    }
  </style>
</head>
<body>

  <h1>Dynamic Event Calendar</h1>

  <div class="btn-container">
    <a href="events.php" class="btn btn-primary">← Back to Event List</a>
    <a href="../reg_student/access.php" class="btn btn-success">← Back to Home</a>
  </div>

  <div id="calendar"></div>

  <!-- Modal for event details -->
  <div class="modal fade" id="eventDetailsModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalLabel">Event Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="font-size:28px;">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h4 id="modal_event_title"></h4>
          <p><strong>Category:</strong> <span id="modal_event_category"></span></p>
          <p><strong>Start Date:</strong> <span id="modal_event_start"></span></p>
          <p><strong>End Date:</strong> <span id="modal_event_end"></span></p>
          <p><strong>Description:</strong></p>
          <p id="modal_event_description"></p>
        </div>
      </div>
    </div>
  </div>

<script>
$(document).ready(function() {
  var events = <?php echo json_encode($events); ?>;

  // Fix end date by adding 1 day for inclusive display (FullCalendar v3)
  events = events.map(event => {
    if(event.end) {
      let endDate = new Date(event.end);
      endDate.setDate(endDate.getDate() + 1);
      event.end = endDate.toISOString().slice(0,10);
    }
    return event;
  });

  $('#calendar').fullCalendar({
    defaultView: 'month',
    editable: false,
    events: events,
    eventColor: '#378006',
    eventRender: function(event, element) {
      element.attr('title', event.title + "\nCategory: " + event.category);
      element.css('cursor', 'pointer');

      // Click event to open modal with details
      element.on('click', function() {
        $('#modal_event_title').text(event.title);
        $('#modal_event_category').text(event.category);
        $('#modal_event_start').text(moment(event.start).format('MMMM Do YYYY'));
        $('#modal_event_end').text(event.end ? moment(event.end).subtract(1, 'days').format('MMMM Do YYYY') : 'N/A'); // subtract 1 day for display because we added 1 day earlier
        $('#modal_event_description').text(event.description || 'No description available.');

        $('#eventDetailsModal').modal('show');
      });
    }
  });
});
</script>

</body>
</html>
