<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../../UHab/student/base.php');
    exit;
}

require_once '../../db/db.php';
require_once 'links.php';

// Get all schedules
$stmt = $pdo->prepare("SELECT * FROM class_schedule WHERE schedule_date >= CURDATE() ORDER BY schedule_date, start_time");
$stmt->execute();
$schedules = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Schedule - Student View</title>
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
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
        
        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .schedule-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .schedule-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            border-color: #667eea;
        }
        
        .schedule-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        
        .schedule-card:hover::before {
            transform: scaleX(1);
        }
        
        .schedule-date {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .course-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .schedule-info {
            color: #4a5568;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        
        .schedule-info span {
            color: #667eea;
            font-weight: 500;
            min-width: 80px;
            display: inline-block;
        }
        
        .department-tag {
            display: inline-block;
            padding: 5px 10px;
            background: #ebf4ff;
            color: #667eea;
            border-radius: 5px;
            font-size: 0.9rem;
            margin-top: 10px;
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
        
        .calendar-link {
            display: block;
            text-align: center;
            margin: 20px 0;
        }
        
        .calendar-link a {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .calendar-link a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .hidden {
            display: none !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include_student_schedule_navigation('view'); ?>
        
        <div class="header">
            <h1>Class Schedule</h1>
            <p>View your upcoming classes and schedules</p>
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
            
            <div class="filter-group">
                <label for="filter-date">Date</label>
                <input type="date" id="filter-date">
            </div>
            
            <div class="filter-buttons">
                <button class="btn btn-primary" onclick="applyFilters()">Filter</button>
                <button class="btn btn-secondary" onclick="clearFilters()">Clear</button>
            </div>
        </div>
        
        <div class="schedule-grid" id="scheduleGrid">
            <?php foreach ($schedules as $schedule): ?>
                <div class="schedule-card"
                     data-course="<?php echo htmlspecialchars($schedule['course_name']); ?>"
                     data-teacher="<?php echo htmlspecialchars($schedule['teacher_name']); ?>"
                     data-date="<?php echo $schedule['schedule_date']; ?>">
                    <div class="schedule-date">
                        <?php echo date('l, F j, Y', strtotime($schedule['schedule_date'])); ?>
                    </div>
                    <div class="course-name"><?php echo htmlspecialchars($schedule['course_name']); ?></div>
                    <div class="schedule-info">
                        <span>Time:</span> <?php echo date('h:i A', strtotime($schedule['start_time'])); ?> -
                        <?php echo date('h:i A', strtotime($schedule['end_time'])); ?>
                    </div>
                    <div class="schedule-info">
                        <span>Teacher:</span> <?php echo htmlspecialchars($schedule['teacher_name']); ?>
                    </div>
                    <div class="schedule-info">
                        <span>Room:</span> <?php echo htmlspecialchars($schedule['room']); ?>
                    </div>
                    <div class="department-tag">
                        <?php echo htmlspecialchars($schedule['department']); ?>
                    </div>
                    <div class="reminder-section">
                        <div class="reminder-input">
                            <input type="datetime-local" id="reminder-time-<?php echo $schedule['id']; ?>" />
                            <button class="btn-reminder" onclick="setReminder(<?php echo $schedule['id']; ?>)">Set Reminder</button>
                        </div>
                        <div class="reminder-status" id="reminder-status-<?php echo $schedule['id']; ?>"></div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if (empty($schedules)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 50px; color: #718096;">
                    <h3>No upcoming classes scheduled</h3>
                    <p>Check back later for new schedules.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="calendar-link">
            <a href="calendar_view.php">View Calendar</a>
        </div>
    </div>
    
    <script>
        // Store all schedules for filtering
        const schedules = <?php echo json_encode($schedules); ?>;
        
        function applyFilters() {
            const searchAll = document.getElementById('search-all').value.toLowerCase();
            const courseFilter = document.getElementById('filter-course').value.toLowerCase();
            const teacherFilter = document.getElementById('filter-teacher').value.toLowerCase();
            const dateFilter = document.getElementById('filter-date').value;
            
            const scheduleCards = document.querySelectorAll('.schedule-card');
            
            scheduleCards.forEach(card => {
                const courseName = card.getAttribute('data-course').toLowerCase();
                const teacherName = card.getAttribute('data-teacher').toLowerCase();
                const scheduleDate = card.getAttribute('data-date');
                
                // Check if search all term matches any field
                const searchAllMatch = !searchAll ||
                    courseName.includes(searchAll) ||
                    teacherName.includes(searchAll) ||
                    card.querySelector('.department-tag').textContent.toLowerCase().includes(searchAll);
                
                const courseMatch = !courseFilter || courseName.includes(courseFilter);
                const teacherMatch = !teacherFilter || teacherName.includes(teacherFilter);
                const dateMatch = !dateFilter || scheduleDate === dateFilter;
                
                if (searchAllMatch && courseMatch && teacherMatch && dateMatch) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Check if all cards are hidden and show no results message
            const visibleCards = document.querySelectorAll('.schedule-card:not(.hidden)');
            const noResults = document.querySelector('.no-results');
            
            if (visibleCards.length === 0 && schedules.length > 0) {
                if (!noResults) {
                    const noResultsDiv = document.createElement('div');
                    noResultsDiv.className = 'no-results';
                    noResultsDiv.innerHTML = '<h3>No schedules match your filters</h3><p>Try adjusting your search criteria.</p>';
                    document.querySelector('.schedule-grid').appendChild(noResultsDiv);
                } else {
                    noResults.style.display = 'block';
                }
            } else {
                if (noResults) {
                    noResults.style.display = 'none';
                }
            }
        }
        
        function clearFilters() {
            document.getElementById('filter-course').value = '';
            document.getElementById('filter-teacher').value = '';
            document.getElementById('filter-date').value = '';
            
            const scheduleCards = document.querySelectorAll('.schedule-card');
            scheduleCards.forEach(card => {
                card.classList.remove('hidden');
            });
            
            const noResults = document.querySelector('.no-results');
            if (noResults) {
                noResults.style.display = 'none';
            }
        }
        
        // Add event listeners for real-time filtering
        document.getElementById('search-all').addEventListener('input', applyFilters);
        document.getElementById('filter-course').addEventListener('input', applyFilters);
        document.getElementById('filter-teacher').addEventListener('input', applyFilters);
        document.getElementById('filter-date').addEventListener('change', applyFilters);
        
        // Function to set reminder
        function setReminder(scheduleId) {
            const reminderTimeInput = document.getElementById('reminder-time-' + scheduleId);
            const reminderTime = reminderTimeInput.value;
            const statusDiv = document.getElementById('reminder-status-' + scheduleId);
            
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
                    schedule_id: scheduleId,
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
