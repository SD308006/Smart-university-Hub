<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dynamic Event Calendar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" rel="stylesheet"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>

  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="top-bar">
  <h2>Events Calendar & Category</h2>
  <a href="../../UHab/admin/dashboard.php" class="btn-back">⬅ Back to Dashboard</a>
</div>


<div class="main-container">
  <div id="calendar"></div>
  <div id="event-category-container"></div>
</div>

<!-- Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="eventForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="eventModalLabel">Add/Edit Event</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="event_id" name="event_id" />
          <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" class="form-control" id="title" name="title" required autocomplete="off"/>
          </div>
          <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="2" autocomplete="off"></textarea>
          </div>
          <div class="form-group">
            <label for="location">Location</label>
            <input type="text" class="form-control" id="location" name="location" autocomplete="off"/>
          </div>
          <div class="form-group">
            <label for="category">Category</label>
            <select id="category" name="category" class="form-control">
              <option value="other">Other</option>
              <option value="holiday">Holiday</option>
              <option value="contest">Contest</option>
              <option value="cultural_and_social">Cultural_and Social</option>
              <option value="academic">Academic</option>
            </select>
          </div>
          <div class="form-row">
            <div class="form-group col">
              <label for="start">Start Date *</label>
              <input type="date" class="form-control" id="start" name="start" required />
            </div>
            <div class="form-group col">
              <label for="end">End Date *</label>
              <input type="date" class="form-control" id="end" name="end" required />
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" id="deleteBtn" class="btn btn-danger mr-auto" style="display:none;">Delete</button>
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(function() {
  function renderEventBoxes(events) {

        const prevMonthStart = moment().subtract(1, 'months').startOf('month');
        const nextMonthEnd = moment().add(1, 'months').endOf('month');

      
        const filteredEvents = events.filter(ev => {
          const start = moment(ev.start);
          return start.isBetween(prevMonthStart, nextMonthEnd, null, '[]'); 
        });

      
        const grouped = {};
        filteredEvents.forEach(ev => {
          (grouped[ev.category || 'other'] = grouped[ev.category || 'other'] || []).push(ev);
        });

      
        const container = $('#event-category-container').empty();


        const categoryInfo = {
          holiday: { label: 'Holiday', class: 'holiday' },
          contest: { label: 'Contest', class: 'contest' },
          cultural_and_social: { label: 'Cultural and Social', class: 'cultural_and_social' },
          academic: { label: 'Academic', class: 'academic' },
          other: { label: 'Other', class: 'other' }
        };

        
        for (const cat in categoryInfo) {
          const evs = grouped[cat] || [];
          if (!evs.length) continue; 

          const box = $(`
            <div class="event-category-box ${categoryInfo[cat].class}">
              <div class="category-title">${categoryInfo[cat].label} (${evs.length})</div>
              <div class="events-list"></div>
            </div>
          `);

          evs.forEach(ev => {
            const start = moment(ev.start).format('MMM D');
            const end = moment(ev.end).format('MMM D');
            const dateText = (start === end) ? start : `${start} - ${end}`;

            box.find('.events-list').append(`
              <div class="event-name" title="${ev.description || ''}">
                <div class="event-date">${dateText}</div>
                <div>${ev.title}</div>
              </div>
            `);
          });

          container.append(box);
        }
      }



  var calendar = $('#calendar').fullCalendar({
    selectable: true,
    editable: true,
    events: 'display_event.php',
    eventLimit: true,
    eventRender: function(event, element) {
      const colors = {
        holiday: '#f43b47',
        contest: '#6a11cb',
        cultural_and_social: '#11998e',
        academic: '#f7971e',
        other: '#4b6cb7'
      };
      element.css('background-color', colors[event.category] || colors.other);
    },
    select: function(start, end) {
      $('#eventForm')[0].reset();
      $('#event_id').val('');
      $('#deleteBtn').hide();
      $('#start').val(start.format('YYYY-MM-DD'));
      $('#end').val(end.subtract(1, 'days').format('YYYY-MM-DD'));
      $('#eventModal').modal('show');
      calendar.fullCalendar('unselect');
    },
    eventClick: function(event) {
      $('#event_id').val(event.id);
      $('#title').val(event.title);
      $('#description').val(event.description);
      $('#location').val(event.location);
      $('#category').val(event.category);
      $('#start').val(moment(event.start).format('YYYY-MM-DD'));
      $('#end').val(moment(event.end).format('YYYY-MM-DD'));
      $('#deleteBtn').show();
      $('#eventModal').modal('show');
    },
    eventAfterAllRender: function() {
      $.getJSON('display_event.php', renderEventBoxes);
    }
  });

  $('#eventForm').submit(function(e) {
    e.preventDefault();
    var id = $('#event_id').val();
    var url = id ? 'update_event.php' : 'save_event.php';

    $.post(url, $(this).serialize(), function(res) {
      if(res.status) {
        $('#eventModal').modal('hide');
        $('#calendar').fullCalendar('refetchEvents');
      } else {
        alert(res.msg || 'Error saving event');
      }
    }, 'json').fail(() => alert('AJAX error while saving event'));
  });

  $('#deleteBtn').click(function() {
    if(!confirm('Are you sure you want to delete this event?')) return;
    var id = $('#event_id').val();

    $.post('delete_event.php', { event_id: id }, function(res) {
      if(res.status) {
        $('#eventModal').modal('hide');
        $('#calendar').fullCalendar('refetchEvents');
      } else {
        alert(res.msg || 'Error deleting event');
      }
    }, 'json').fail(() => alert('AJAX error while deleting event'));
  });
});
</script>

</body>
</html>
