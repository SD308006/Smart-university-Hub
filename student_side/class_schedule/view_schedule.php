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

// Get filter values
$search = trim($_GET['search'] ?? '');
$department = trim($_GET['department'] ?? '');
$semester = trim($_GET['semester'] ?? '');
// Removed section filter

// Build query conditions
$where = "WHERE schedule_date >= CURDATE()";
$params = [];

if ($search) {
    $where .= " AND (course_name LIKE ? OR teacher_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($department) {
    $where .= " AND department = ?";
    $params[] = $department;
}
if ($semester) {
    // First check if semester column exists
    try {
        $check_column = $pdo->query("SHOW COLUMNS FROM class_schedule LIKE 'semester'");
        if ($check_column->rowCount() > 0) {
            $where .= " AND semester = ?";
            $params[] = $semester;
        }
    } catch (PDOException $e) {
        // If there's an error, skip the semester filter
        error_log("Semester column not found: " . $e->getMessage());
    }
}
// Remove section filter

// Get all schedules
$stmt = $pdo->prepare("SELECT * FROM class_schedule $where ORDER BY schedule_date, start_time");
$stmt->execute($params);
$schedules = $stmt->fetchAll();

// Group schedules by date for better display
$schedulesByDate = [];
foreach ($schedules as $schedule) {
    $date = $schedule['schedule_date'];
    if (!isset($schedulesByDate[$date])) {
        $schedulesByDate[$date] = [];
    }
    $schedulesByDate[$date][] = $schedule;
}

// Get distinct departments for filter
$departments = $pdo->query("SELECT DISTINCT department FROM class_schedule ORDER BY department")->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Schedule - Student View</title>
    <link rel="stylesheet" href="../student/style.css">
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
            margin-top: 30px;
        }
        
        .date-group {
            margin-bottom: 35px;
        }
        
        .date-group-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
            width: fit-content;
            max-width: 100%;
        }
        
        .classes-for-date {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            width: 100%;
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
            box-sizing: border-box;
        }
        
        @media (max-width: 768px) {
            .classes-for-date {
                grid-template-columns: 1fr;
            }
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
        
        .schedule-card.next-class {
            border-color: #22c55e;
            box-shadow: 0 6px 12px rgba(34, 197, 94, 0.2);
        }
        
        .next-class-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #22c55e;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 6px rgba(34, 197, 94, 0.4);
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
        
        .card-day-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
        
        .schedule-info.time-info {
            display: block;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .schedule-info.time-info span {
            display: block;
            color: #667eea;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .schedule-info.time-info .time-value {
            color: #2d3748;
            font-weight: 600;
            font-size: 1.1rem;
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
<?php require('../student/header.php'); ?>
    <div class="container">
        <?php include_student_schedule_navigation('view'); ?>
        
        <div class="header">
            <h1>Class Schedule</h1>
            
        </div>
        
        <div class="filters">
            <form method="get" class="w-100">
                <div class="d-flex flex-wrap gap-3">
                    <div class="filter-group">
                        <label for="search">Search All</label>
                        <input type="text" id="search" name="search" placeholder="Search courses, teachers..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="filter-group">
                        <label for="department">Department</label>
                        <select id="department" name="department">
                            <option value="">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept); ?>" <?php if($department===$dept) echo 'selected'; ?>><?php echo htmlspecialchars($dept); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester">
                            <option value="">All Semesters</option>
                            <?php 
                            $semesters = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th'];
                            foreach ($semesters as $sem): ?>
                                <option value="<?php echo $sem; ?>" <?php if($semester===$sem) echo 'selected'; ?>><?php echo $sem; ?> Semester</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-buttons">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="view_schedule.php" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="schedule-grid" id="scheduleGrid">
            <?php if (empty($schedules)): ?>
                <div style="text-align: center; padding: 50px; background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <svg style="width: 80px; height: 80px; margin: 0 auto 20px; opacity: 0.5;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 style="color: #2d3748; margin-bottom: 10px;">No Upcoming Classes Found</h3>
                    <p style="color: #718096;">There are no scheduled classes at the moment.<br>Try adjusting your filters or check back later.</p>
                </div>
            <?php else: ?>
                <?php 
                $isFirstClass = true;
                foreach ($schedulesByDate as $date => $classesOnDate): 
                ?>
                    <div class="date-group">
                        <div class="date-group-header">
                            📅 <?php echo date('l, F j, Y', strtotime($date)); ?>
                        </div>
                        <div class="classes-for-date">
                            <?php foreach ($classesOnDate as $schedule): ?>
                                <div class="schedule-card <?php echo $isFirstClass ? 'next-class' : ''; ?>"
                                     data-course="<?php echo htmlspecialchars($schedule['course_name']); ?>"
                                     data-teacher="<?php echo htmlspecialchars($schedule['teacher_name']); ?>"
                                     data-date="<?php echo $schedule['schedule_date']; ?>">
                                    
                                    <?php if ($isFirstClass): ?>
                                        <div class="next-class-badge">📍 Next Class</div>
                                        <?php $isFirstClass = false; ?>
                                    <?php endif; ?>
                                    
                                    <div class="card-day-name"><?php echo date('l', strtotime($schedule['schedule_date'])); ?></div>
                                    <div class="course-name"><?php echo htmlspecialchars($schedule['course_name']); ?></div>
                                    <div class="schedule-info time-info">
                                        <span>Time</span>
                                        <span class="time-value"><?php echo date('g:i A', strtotime($schedule['start_time'])); ?> – <?php echo date('g:i A', strtotime($schedule['end_time'])); ?></span>
                                    </div>
                                    <div class="schedule-info">
                                        <span>Room:</span> <?php echo htmlspecialchars($schedule['room']); ?>
                                    </div>
                                    <div class="schedule-info">
                                        <span>Teacher:</span> <?php echo htmlspecialchars($schedule['teacher_name']); ?>
                                    </div>
                                    <div class="schedule-info">
                                        <span>Semester:</span> <?php echo isset($schedule['semester']) ? htmlspecialchars($schedule['semester']) : '1st'; ?>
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
                        </div>
                    </div>
                <?php endforeach; ?>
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
            const searchFilter = document.getElementById('search').value.toLowerCase();
            const departmentFilter = document.getElementById('department').value;
            const semesterFilter = document.getElementById('semester').value;
            
            const scheduleCards = document.querySelectorAll('.schedule-card');
            let visibleCount = 0;
            
            scheduleCards.forEach(card => {
                const courseName = card.querySelector('.course-name').textContent.toLowerCase();
                const scheduleInfos = card.querySelectorAll('.schedule-info');
                const teacherText = scheduleInfos[2] ? scheduleInfos[2].textContent.toLowerCase() : '';
                const department = card.querySelector('.department-tag').textContent.toLowerCase();
                const semesterText = scheduleInfos[3] ? scheduleInfos[3].textContent.toLowerCase() : '';
                
                // Check if search term matches any field
                const searchMatch = !searchFilter ||
                    courseName.includes(searchFilter) ||
                    teacherText.includes(searchFilter) ||
                    department.includes(searchFilter);
                
                const departmentMatch = !departmentFilter || department.includes(departmentFilter.toLowerCase());
                const semesterMatch = !semesterFilter || semesterText.includes(semesterFilter.toLowerCase());
                
                if (searchMatch && departmentMatch && semesterMatch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Hide date groups with no visible cards
            document.querySelectorAll('.date-group').forEach(group => {
                const visibleCardsInGroup = group.querySelectorAll('.schedule-card:not(.hidden)');
                if (visibleCardsInGroup.length === 0) {
                    group.style.display = 'none';
                } else {
                    group.style.display = 'block';
                }
            });
            
            // Show/hide no results message
            const noResults = document.querySelector('.no-results');
            if (visibleCount === 0 && schedules.length > 0) {
                if (!noResults) {
                    const noResultsDiv = document.createElement('div');
                    noResultsDiv.className = 'no-results';
                    noResultsDiv.style.cssText = 'text-align: center; padding: 50px; background: white; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-top: 20px;';
                    noResultsDiv.innerHTML = '<h3 style="color: #2d3748; margin-bottom: 10px;">No Classes Match Your Filters</h3><p style="color: #718096;">Try adjusting your search criteria or clearing filters.</p>';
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
            document.getElementById('search').value = '';
            document.getElementById('department').value = '';
            document.getElementById('semester').value = '';
            
            const scheduleCards = document.querySelectorAll('.schedule-card');
            scheduleCards.forEach(card => {
                card.classList.remove('hidden');
            });
            
            // Show all date groups
            document.querySelectorAll('.date-group').forEach(group => {
                group.style.display = 'block';
            });
            
            const noResults = document.querySelector('.no-results');
            if (noResults) {
                noResults.style.display = 'none';
            }
        }
        
        // Add event listeners for real-time filtering
        document.getElementById('search').addEventListener('input', applyFilters);
        document.getElementById('department').addEventListener('change', applyFilters);
        document.getElementById('semester').addEventListener('change', applyFilters);
        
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
