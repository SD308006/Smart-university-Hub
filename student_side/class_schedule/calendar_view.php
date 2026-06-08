<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

require_once '../../db/db.php';
require_once 'links.php';
// Check for due reminders and create notifications
require_once('check_reminders.php');

// Fetch all class schedules from database
$stmt = $pdo->prepare("SELECT id, course_name, department, teacher_name, schedule_date, start_time, end_time, room, semester FROM class_schedule WHERE schedule_date >= CURDATE() ORDER BY schedule_date, start_time");
$stmt->execute();
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

$events = [];

if (!empty($schedules)) {
    foreach ($schedules as $schedule) {
        // Create a combined datetime for start and end
        $start_datetime = $schedule['schedule_date'] . ' ' . $schedule['start_time'];
        $end_datetime = $schedule['schedule_date'] . ' ' . $schedule['end_time'];
        
        // Assign color based on department
        $department = strtolower($schedule['department']);
        $color = '#378006'; // default color
        switch ($department) {
            case 'cse': $color = '#4d79ff'; break;
            case 'eee': $color = '#ff6b6b'; break;
            case 'bba': $color = '#3ba85fff'; break;
            case 'eng': $color = '#ffb84d'; break;
        }

        $events[] = [
            'id' => $schedule['id'],
            'title' => $schedule['course_name'] . ' (' . $schedule['room'] . ')',
            'start' => $start_datetime,
            'end' => $end_datetime,
            'department' => $schedule['department'],
            'teacher' => $schedule['teacher_name'],
            'room' => $schedule['room'],
            'semester' => $schedule['semester'] ?? 'N/A',
            'color' => $color,
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Class Schedule Calendar</title>
  <link rel="stylesheet" href="../student/style.css">

  <!-- FullCalendar CSS & JS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" rel="stylesheet" />
  
  <style>
      .filters {
          background: white;
          padding: 15px;
          border-radius: 10px;
          box-shadow: 0 2px 4px rgba(0,0,0,0.1);
          margin: 20px auto;
          max-width: 1200px;
          display: flex;
          flex-wrap: wrap;
          gap: 15px;
          align-items: center;
      }
      
      .filter-group {
          display: flex;
          flex-direction: column;
          flex: 1;
          min-width: 200px;
      }
      
      .filter-group label {
          font-weight: 600;
          margin-bottom: 5px;
          color: #2d3748;
      }
      
      .filter-group select, .filter-group input {
          padding: 8px 12px;
          border: 1px solid #e2e8f0;
          border-radius: 5px;
          font-size: 1rem;
      }
      
      .filter-buttons {
          display: flex;
          gap: 10px;
          align-items: flex-end;
      }
      
      .btn {
          padding: 8px 16px;
          border: none;
          border-radius: 5px;
          cursor: pointer;
          font-weight: 600;
          transition: all 0.2s;
      }
      
      .btn-primary {
          background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
          color: white;
      }
      
      .btn-secondary {
          background: #e2e8f0;
          color: #2d3748;
      }
      
      .btn:hover {
          transform: translateY(-2px);
          box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      }
  </style>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>

  <!-- Bootstrap CSS & JS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"/>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

  <style>
    body {
      padding: 20px;
      font-family: 'Inter', sans-serif;
      background: #f5f7fb;
    }
    h1 {
      text-align: center;
      color: #2d3748;
      margin-bottom: 30px;
      font-weight: 700;
    }
    #calendar {
      max-width: 1200px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .btn-container {
      max-width: 1200px;
      margin: 20px auto;
      display: flex;
      justify-content: space-between;
    }
    .btn-primary, .btn-success {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      font-weight: 600;
    }
    .btn-primary:hover, .btn-success:hover {
      background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
      transform: translateY(-2px);
    }
    /* Modal style overrides */
    .modal-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }
    .modal-title {
      font-weight: 700;
    }
    .schedule-details {
      padding: 15px;
      background: #f8f9fa;
      border-radius: 8px;
      margin: 10px 0;
    }
    .detail-item {
      margin: 8px 0;
      display: flex;
    }
    .detail-label {
        font-weight: 600;
        min-width: 100px;
        color: #4a5568;
    }
    
    .reminder-section {
        margin-top: 15px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 5px;
    }
    
    .reminder-input {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .reminder-input input {
        flex: 1;
        padding: 5px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
    }
    
    .btn-reminder {
        background: #4c51bf;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 0.9rem;
    }
    
    .btn-reminder:hover {
        background: #434190;
    }
    
    .reminder-status {
        font-size: 0.8rem;
        color: #4a5568;
        margin-top: 5px;
    }
  </style>
</head>
<body>
<?php require('../student/header.php'); ?>
<?php include_student_schedule_navigation('calendar'); ?>

  <h1>Class Schedule Calendar</h1>

  <div class="btn-container">
    <a href="view_schedule.php" class="btn btn-primary">← Back to Schedule List</a>
    <a href="../student/access.php" class="btn btn-success">← Back to Home</a>
  </div>
  
  <div class="filters">
    <div class="filter-group">
        <label for="search-all">Search All Fields</label>
        <input type="text" id="search-all" placeholder="Search courses, teachers, rooms...">
    </div>
    
    <div class="filter-group">
        <label for="filter-course">Course Name</label>
        <input type="text" id="filter-course" placeholder="Search courses...">
    </div>
    
    <div class="filter-group">
        <label for="filter-teacher">Teacher</label>
        <input type="text" id="filter-teacher" placeholder="Search teachers...">
    </div>
    
    <div class="filter-buttons">
        <button class="btn btn-primary" onclick="applyFilters()">Filter</button>
        <button class="btn btn-secondary" onclick="clearFilters()">Clear</button>
    </div>
  </div>

  <div id="calendar"></div>

  <!-- Modal for schedule details -->
  <div class="modal fade" id="scheduleDetailsModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalLabel">Class Schedule Details</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="font-size:28px;">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h4 id="modal_schedule_title"></h4>
          <div class="schedule-details">
            <div class="detail-item">
              <span class="detail-label">Department:</span>
              <span id="modal_schedule_department"></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Teacher:</span>
              <span id="modal_schedule_teacher"></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Date:</span>
              <span id="modal_schedule_date"></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Time:</span>
              <span id="modal_schedule_time"></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Room:</span>
              <span id="modal_schedule_room"></span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Semester:</span>
              <span id="modal_schedule_semester"></span>
            </div>
            <div class="reminder-section">
                <div class="reminder-input">
                    <input type="datetime-local" id="modal-reminder-time" />
                    <button class="btn-reminder" onclick="setModalReminder()">Set Reminder</button>
                </div>
                <div class="reminder-status" id="modal-reminder-status"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<script>
$(document).ready(function() {
  var events = <?php echo json_encode($events); ?>;

  $('#calendar').fullCalendar({
    defaultView: 'month',
    editable: false,
    events: events,
    eventRender: function(event, element) {
      element.attr('title', event.title + "\nDepartment: " + event.department + "\nTeacher: " + event.teacher);
      element.css('cursor', 'pointer');
      element.css('border', 'none');
      element.css('border-radius', '5px');

      // Click event to open modal with details
      element.on('click', function() {
        currentScheduleId = event.id; // Store the schedule ID
        $('#modal_schedule_title').text(event.title);
        $('#modal_schedule_department').text(event.department);
        $('#modal_schedule_teacher').text(event.teacher);
        $('#modal_schedule_date').text(moment(event.start).format('MMMM Do YYYY'));
        $('#modal_schedule_time').text(moment(event.start).format('h:mm A') + ' - ' + moment(event.end).format('h:mm A'));
        $('#modal_schedule_room').text(event.room);
        $('#modal_schedule_semester').text(event.semester || 'N/A');
        
        // Clear previous status
        document.getElementById('modal-reminder-status').textContent = '';
        
        $('#scheduleDetailsModal').modal('show');
      });
    },
    header: {
      left: 'prev,next today',
      center: 'title',
      right: 'month,agendaWeek,agendaDay'
    }
  });
});

  // Store all events for filtering
  var allEvents = <?php echo json_encode($events); ?>;
  
  function applyFilters() {
      const searchAll = document.getElementById('search-all').value.toLowerCase();
      const courseFilter = document.getElementById('filter-course').value.toLowerCase();
      const teacherFilter = document.getElementById('filter-teacher').value.toLowerCase();
      
      // Filter events based on criteria
      const filteredEvents = allEvents.filter(event => {
          // Check if search all term matches any field
          const searchAllMatch = !searchAll ||
              event.title.toLowerCase().includes(searchAll) ||
              event.teacher.toLowerCase().includes(searchAll) ||
              event.room.toLowerCase().includes(searchAll) ||
              event.department.toLowerCase().includes(searchAll);
          
          const titleMatch = !courseFilter || event.title.toLowerCase().includes(courseFilter);
          const teacherMatch = !teacherFilter || event.teacher.toLowerCase().includes(teacherFilter);
          
          return searchAllMatch && titleMatch && teacherMatch;
      });
      
      // Update calendar with filtered events
      $('#calendar').fullCalendar('removeEvents');
      $('#calendar').fullCalendar('addEventSource', filteredEvents);
  }
  
  function clearFilters() {
      document.getElementById('filter-course').value = '';
      document.getElementById('filter-teacher').value = '';
      
      // Reset calendar to show all events
      $('#calendar').fullCalendar('removeEvents');
      $('#calendar').fullCalendar('addEventSource', allEvents);
  }
  
  // Add event listeners for real-time filtering
  document.getElementById('search-all').addEventListener('input', applyFilters);
  document.getElementById('filter-course').addEventListener('input', applyFilters);
  document.getElementById('filter-teacher').addEventListener('input', applyFilters);
  
  // Store current schedule ID for modal reminder
  let currentScheduleId = null;
  
  // Function to check if reminder is already set for a schedule
  function checkExistingReminder(scheduleId) {
      // In a real implementation, this would make an AJAX call to check if a reminder exists
      // For now, we'll just clear the status and input
      document.getElementById('modal-reminder-status').textContent = '';
      document.getElementById('modal-reminder-time').value = '';
  }
  
  // Function to set reminder from modal
  function setModalReminder() {
      if (!currentScheduleId) return;
      
      const reminderTimeInput = document.getElementById('modal-reminder-time');
      const reminderTime = reminderTimeInput.value;
      const statusDiv = document.getElementById('modal-reminder-status');
      
      if (!reminderTime) {
          statusDiv.textContent = 'Please select a reminder time';
          statusDiv.style.color = 'red';
          return;
      }
      
      // Send request to set reminder
      fetch('set_reminder.php', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
          },
          body: JSON.stringify({
              schedule_id: currentScheduleId,
              reminder_time: reminderTime
          })
      })
      .then(response => response.json())
      .then(data => {
          if (data.success) {
              statusDiv.textContent = 'Reminder set successfully!';
              statusDiv.style.color = 'green';
          } else {
              statusDiv.textContent = 'Error: ' + data.message;
              statusDiv.style.color = 'red';
          }
      })
      .catch(error => {
          statusDiv.textContent = 'Error setting reminder';
          statusDiv.style.color = 'red';
      });
  }
  
</script>

</body>
</html>