<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}
require '../../UHab/admin/inc/essentials.php';
require '../../UHab/admin/inc/admin_sidebar.php';

// Only superadmin or event manager can access
if (!isSuperAdmin() && !isEventManager()) {
    header('Location: ../../UHab/admin/dashboard.php');
    exit;
}
?>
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

          <div class="form-group">
            <label>Department</label>
            <select name="department" id="department" class="form-control">
              <option value="all">All</option>
              <option value="CSE">CSE</option>
              <option value="LLB">LLB</option>
              <option value="BBA">BBA</option>
              <option value="ENG">ENG</option>
            </select>
          </div>

          <div class="form-group">
            <label>Batch</label>
            <input 
              type="text" 
              name="batch" 
              id="batch"
              class="form-control"
              value="All"
              placeholder="Type 4-digit year or All"
              autocomplete="off"
            >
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

<!-- See More Modal -->
<div class="modal fade" id="seeMoreModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="seeMoreTitle"></h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body" id="seeMoreBody"></div>
    </div>
  </div>
</div>

<script>
$(function () {

  function refreshAll() {
    $('#calendar').fullCalendar('refetchEvents');
    $.getJSON('display_event.php', renderEventBoxes);
  }

 function renderEventBoxes(events) {
  const grouped = {};
  events.forEach(ev => {
    (grouped[ev.category || 'other'] = grouped[ev.category || 'other'] || []).push(ev);
  });

  const container = $('#event-category-container').empty();

  const categoryInfo = {
    holiday: { label: 'Holiday', class: 'holiday' },
    contest: { label: 'Contest', class: 'contest' },
    cultural_and_social: { label: 'Cultural & Social', class: 'cultural_and_social' },
    academic: { label: 'Academic', class: 'academic' },
    other: { label: 'Other', class: 'other' }
  };

  for (const cat in categoryInfo) {
    const evs = grouped[cat] || [];
    if (!evs.length) continue;

    evs.sort((a,b) => new Date(b.start) - new Date(a.start));

    const box = $(`
      <div class="event-category-box ${categoryInfo[cat].class}">
        <div class="category-title">
          ${categoryInfo[cat].label} (${evs.length})
          <button class="see-more see-more-btn" data-cat="${cat}">See More</button>
        </div>
        <div class="events-list"></div>
      </div>
    `);

        evs.slice(0, 2).forEach(ev => {
            const start = moment(ev.start).format('MMM D');
            const end = moment(ev.end_real || ev.start).format('MMM D');
            const dateText = (start === end) ? start : `${start} - ${end}`;

            // Rating only if exists
            let ratingHtml = ev.avg_rating ? `<div class="event-rating">⭐ ${ev.avg_rating}</div>` : '';

            // Comment count only if >0
            let commentHtml = '';
            if(ev.comment_count && ev.comment_count > 0){
                commentHtml = `<div class="event-comment-count">💬 ${ev.comment_count}</div>`;
            }

            box.find('.events-list').append(`
                <div class="event-name">
                    <div class="event-title">${ev.title}</div>
                    <div class="event-date">${dateText}</div>
                    ${ratingHtml}
                    ${commentHtml}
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
    
  
    eventRender: function (event, element) {
      const colors = {
        holiday: '#f43b47',
        contest: '#6a11cb',
        cultural_and_social: '#11998e',
        academic: '#f7971e',
        other: '#4b6cb7'
      };
    
      element.css('background-color', colors[event.category] || colors.other);
    },

    select: function (start, end) {
      const today = moment().startOf('day');

      if (start.isBefore(today)) {
        alert('You cannot add events for past dates.');
        calendar.fullCalendar('unselect');
        return;
      }

      $('#eventForm')[0].reset();
      $('#event_id').val('');
      $('#deleteBtn').hide();

      $('#start').val(start.format('YYYY-MM-DD'));
      $('#end').val(end.clone().subtract(1, 'days').format('YYYY-MM-DD'));

      $('#eventModal').modal('show');
    },

    eventClick: function (event) {
      $('#event_id').val(event.id);
      $('#title').val(event.title);
      $('#description').val(event.description);
      $('#location').val(event.location);
      $('#category').val(event.category);
      $('#department').val(event.department);

      $('#batch').val((event.batch || 'ALL').toUpperCase());

      $('#start').val(moment(event.start).format('YYYY-MM-DD'));
      $('#end').val(
          moment(event.end_real || event.start).format('YYYY-MM-DD')
        );


      $('#deleteBtn').show();
      $('#eventModal').modal('show');
    },

    // NEW: Drag & Drop update
    eventDrop: function(event) {
      $.post('update_event.php', {
        event_id: event.id,
        start: moment(event.start).format('YYYY-MM-DD'),
        end: moment(event.end || event.start).format('YYYY-MM-DD')
      }, function(res) {
        if (!res.status) alert(res.msg || 'Update failed');
        refreshAll();
      }, 'json');
    },

    // NEW: Resize update
    eventResize: function(event) {
      $.post('update_event.php', {
        event_id: event.id,
        start: moment(event.start).format('YYYY-MM-DD'),
        end: moment(event.end || event.start).format('YYYY-MM-DD')
      }, function(res) {
        if (!res.status) alert(res.msg || 'Update failed');
        refreshAll();
      }, 'json');
    },

    eventAfterAllRender: function() {
      $.getJSON('display_event.php', renderEventBoxes);
    }
  });

  $('#eventForm').submit(function (e) {
    e.preventDefault();

    let batch = $('#batch').val().trim().toUpperCase();
    const startDate = $('#start').val();
    const endDate = $('#end').val();
    const today = new Date().toISOString().split('T')[0];

    if (batch !== 'ALL') {
      if (!/^\d{4}$/.test(batch)) {
        alert('Batch must be "ALL" or a valid 4-digit year.');
        return;
      }

      const year = parseInt(batch);
      if (year < 2000 || year > new Date().getFullYear() + 1) {
        alert('Batch year must be between 2000 and next year.');
        return;
      }
    }
    $('#batch').val(batch);

    if (startDate < today) {
      alert('Events cannot be created for past dates.');
      return;
    }

    if (endDate < startDate) {
      alert('End date must be the same as or later than the start date.');
      return;
    }

    const eventId = $('#event_id').val();
    const url = eventId ? 'update_event.php' : 'save_event.php';

    $.post(url, $(this).serialize(), function (res) {
      if (res.status) {
        $('#eventModal').modal('hide');
        refreshAll(); // <-- NEW
      } else {
        alert(res.msg || 'Failed to save the event.');
      }
    }, 'json').fail(() => {
      alert('Server error occurred while saving the event.');
    });
  });

  $('#deleteBtn').click(function () {
    if (!confirm('Are you sure you want to delete this event?')) return;

    $.post('delete_event.php', { event_id: $('#event_id').val() }, function (res) {
      if (res.status) {
        $('#eventModal').modal('hide');
        refreshAll(); // <-- NEW
      } else {
        alert(res.msg || 'Failed to delete the event.');
      }
    }, 'json');
  });

$(document).on('click', '.see-more', function() {
  const cat = $(this).data('cat');

  $.getJSON('display_event.php', function(events) {
    const filtered = events.filter(e => e.category === cat);

    let html = '';

    // Promise array
    let promises = filtered.map(ev => {

      const start = moment(ev.start).format('MMM D, YYYY');
      const end = moment(ev.end_real).format('MMM D, YYYY');

      html += `
        <div class="modal-event">
          <h4>${ev.title}</h4>
          <p><b>Date:</b> ${start} - ${end}</p>
          <p><b>Location:</b> ${ev.location || 'None'}</p>
          <p><b>Description:</b> ${ev.description || 'None'}</p>
          <p><b>Department:</b> ${ev.department}</p>
          <p><b>Batch:</b> ${(ev.batch || 'ALL').toUpperCase()}</p>

          <div class="feedback-list" id="feedback-${ev.id}"></div>
        </div>
      `;

      return $.getJSON('event_feedback_list.php?event_id=' + ev.id)
        .then(feedbacks => {
          let feedbackHtml = '';

          if(feedbacks.length === 0){
            feedbackHtml = `<p><b>Feedback:</b> No feedback yet</p>`;
          } else {
              feedbacks.forEach((fb, index) => {
                  // Rating only if exists
                  let ratingText = fb.rating ? `⭐ ${fb.rating}` : '';
                  
                  // Comment only if exists
                  let commentText = fb.comment ? fb.comment : 'No comment';

                  feedbackHtml += `
                      <div class="single-feedback">
                        <p><b>${index + 1}.</b> ${ratingText ? `<b>Rating:</b> ${ratingText}` : ''}</p>
                        <p><b>Comment:</b> ${commentText}</p>
                        <p><b>By:</b> ${fb.email}</p>
                      </div>
                  `;
              });

          }


          // Append feedback to this event
          html = html.replace(
            `<div class="feedback-list" id="feedback-${ev.id}"></div>`,
            `<div class="feedback-list" id="feedback-${ev.id}">${feedbackHtml}</div>`
          );
        });
    });

    Promise.all(promises).then(() => {
      $('#seeMoreTitle').text(cat.toUpperCase() + ' EVENTS');
      $('#seeMoreBody').html(html);
      $('#seeMoreModal').modal('show');
    });

  });
});



});



</script>



</body>
</html>
