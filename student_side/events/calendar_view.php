<?php
require('../../admin_side/events/db_connect.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
    exit;
}

require('../student/header.php');

// Fetch events
$sql = "SELECT event_id, title, description, start, end, category, department, batch 
        FROM events ORDER BY start ASC";
$res = $conn->query($sql);

$events = [];

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {

        $categoryLower = strtolower(str_replace(' ', '_', $row['category']));
        $color = '#75b7c0';

        switch ($categoryLower) {
            case 'holiday': $color = '#ff6b6b'; break;
            case 'contest': $color = '#4d79ff'; break;
            case 'cultural_and_social': $color = '#3ba85f'; break;
            case 'academic': $color = '#ffb84d'; break;
        }

        $events[] = [
            'title'       => $row['title'],
            'description' => $row['description'],
            'start'       => $row['start'],
            'end'         => $row['end'],
            'category'    => $row['category'],
            'department'  => strtoupper($row['department']),
            'batch'       => $row['batch'],
            'color'       => $color
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dynamic Event Calendar</title>

<!-- CSS -->
<link rel="stylesheet" href="../student/style.css">
<link rel="stylesheet" href="../css/command.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css">

<!-- JS (ORDER IS IMPORTANT) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>


<style>
body{
  font-family:"Poppins",sans-serif;
  background: #e5f8f4ef;
}

/* TITLE */
h1{
  text-align:center;
  font-weight:900;
  color:#1e3a8a;
  margin-bottom:30px;
  letter-spacing:.5px;
}

/* CALENDAR CARD */
#calendar{
  max-width:920px;
  margin:auto;
  background:#fff;
  padding:18px;
  border-radius:18px;
  box-shadow:0 25px 70px rgba(0,0,0,.18);
}

.btn-container{
  max-width:920px;
  margin:25px auto;
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:20px;
  flex-wrap:nowrap;
}

.btn-container .btn{
  flex:1;
  max-width:260px;
  height:48px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:15px;
  font-weight:700;
  border-radius:999px;
  letter-spacing:.3px;
  box-shadow:0 14px 30px rgba(0,0,0,.2);
  transition:.3s;
}

.btn-container .btn:hover{
  transform:translateY(-3px);
}

/* MODAL */
.modal-dialog{
  margin-top:70px;
}

.modal-content{
  border-radius:22px;
  border:none;
  box-shadow:0 40px 100px rgba(0,0,0,.45);
}

.modal-header{
  background:linear-gradient(135deg,#4f46e5,#6366f1);
  color:#fff;
  border:none;
  padding:18px 22px;
}

.modal-title{
  font-weight:900;
  letter-spacing:.4px;
}


.modal-close {
  pointer-events: auto;
  cursor: pointer;
}



.modal-body{
  padding:22px;
  font-size:15px;
  color:#1f2937;
}

.modal-body h4{
  font-weight:900;
  margin-bottom:12px;
  color:#111827;
}

.modal-body p{
  margin-bottom:8px;
}

.fc-toolbar h2{
  font-size:22px;
  font-weight:800;
  color:#1e3a8a;
}

.fc-button{
  background:#e0e7ff !important;
  border:none !important;
  color:#1e3a8a !important;
  font-weight:700;
  border-radius:8px !important;
}

.fc-event{
  border-radius:8px !important;
  padding:4px 6px !important;
  font-size:13px;
  font-weight:600;
  box-shadow:0 6px 15px rgba(0,0,0,.2);
}


</style>
</head>

<body>

<div class="container mt-4">
  <h1>Dynamic Event Calendar</h1>

  <div class="btn-container">
    <a href="events.php" class="btn btn-primary">← Back to Event List</a>
    <a href="../student/access.php" class="btn btn-success">← Back to Home</a>
  </div>

  <div id="calendar"></div>
</div>

<!-- MODAL -->
 <div class="modal fade" id="eventDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">📌 Event Details</h5>
        <button type="button" class="close modal-close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>


      <div class="modal-body">
        <h4 id="m_title"></h4>
        <p><strong>Category:</strong> <span id="m_category"></span></p>
        <p><strong>Department:</strong> <span id="m_department"></span></p>
        <p><strong>Batch:</strong> <span id="m_batch"></span></p>
        <p><strong>Start:</strong> <span id="m_start"></span></p>
        <p><strong>End:</strong> <span id="m_end"></span></p>
        <p id="m_desc"></p>
      </div>

    </div>
  </div>
</div>


<script>
$(function(){

  var events = <?php echo json_encode($events); ?>;

  events = events.map(e=>{
    if(e.end){
      let d = new Date(e.end);
      d.setDate(d.getDate()+1);
      e.end = d.toISOString().slice(0,10);
    }
    return e;
  });

  $('#calendar').fullCalendar({
    defaultView:'month',
    editable:false,
    events:events,

    eventClick:function(event){
      $('#m_title').text(event.title);
      $('#m_category').text(event.category);
      $('#m_department').text(event.department);
      $('#m_batch').text(event.batch);
      $('#m_start').text(moment(event.start).format('MMMM Do YYYY'));
      $('#m_end').text(moment(event.end).subtract(1,'days').format('MMMM Do YYYY'));
      $('#m_desc').text(event.description || 'No description');

      $('#eventDetailsModal').modal('show');
    }
  });

});

$(document).on('click', '[data-dismiss="modal"]', function () {
  $('#eventDetailsModal').modal('hide');
});


</script>

</body>
</html>
