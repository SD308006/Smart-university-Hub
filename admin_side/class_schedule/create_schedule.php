<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}
require_once '../../db/db.php';
require_once '../../UHab/admin/inc/essentials.php';
adminLogin();

// Initialize form values (for state preservation on error)
$course = '';
$department = '';
$teachers = '';
$room = '';
$start_date = '';
$end_date = '';
$start_time = '';
$end_time = '';
$semester = '';
$repeat_days = [];

// Handle form submission
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store form values for state preservation
    $course = trim($_POST['course'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $teachers = trim($_POST['teachers'] ?? '');
    $room = trim($_POST['room'] ?? '');
    $start_date = trim($_POST['start_date'] ?? '');
    $end_date = trim($_POST['end_date'] ?? '');
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $repeat_days = $_POST['repeat_days'] ?? [];

    if ($course && $department && $teachers && $room && $start_date && $end_date && $start_time && $end_time && $semester && !empty($repeat_days)) {
        try {
            // Map day names to PHP 'N' format (1=Monday, 7=Sunday)
            $dayNameToNumber = [
                'Monday' => 1,
                'Tuesday' => 2,
                'Wednesday' => 3,
                'Thursday' => 4,
                'Friday' => 5,
                'Saturday' => 6,
                'Sunday' => 7
            ];
            
            // Convert selected day names to numbers
            $selectedDayNumbers = [];
            foreach ($repeat_days as $dayName) {
                if (isset($dayNameToNumber[$dayName])) {
                    $selectedDayNumbers[] = $dayNameToNumber[$dayName];
                }
            }
            
            // Begin transaction for data integrity
            $pdo->beginTransaction();
            
            // Prepare conflict check statement
            // Checks for overlapping time ranges where:
            // - Same schedule_date
            // - (Same room OR same teacher)
            // - Time ranges overlap: start_time < existing_end_time AND end_time > existing_start_time
            $checkConflictStmt = $pdo->prepare("
                SELECT id, room, teacher_name, schedule_date, start_time, end_time 
                FROM class_schedule 
                WHERE schedule_date = ? 
                AND (
                    room = ? OR teacher_name = ?
                )
                AND (
                    start_time < ? AND end_time > ?
                )
                LIMIT 1
            ");
            
            // Prepare insert statement (reuse for all dates)
            $insertStmt = $pdo->prepare("INSERT INTO class_schedule (course_name, department, teacher_name, schedule_date, start_time, end_time, room, semester) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            // Create DateTime objects for iteration
            $currentDate = new DateTime($start_date);
            $endDateObj = new DateTime($end_date);
            
            $insertCount = 0;
            $firstScheduleId = null;
            $conflictDate = null;
            $conflictDetails = null;
            
            // Loop through each date in range
            while ($currentDate <= $endDateObj) {
                // Get day of week (1=Monday, 7=Sunday)
                $dayOfWeek = (int)$currentDate->format('N');
                
                // Check if this day matches any selected repeat days
                if (in_array($dayOfWeek, $selectedDayNumbers)) {
                    $dateStr = $currentDate->format('Y-m-d');
                    
                    // Check for conflicts before inserting
                    // Parameters: schedule_date, room, teacher_name, end_time, start_time
                    $checkConflictStmt->execute([
                        $dateStr,
                        $room,
                        $teachers,
                        $end_time,
                        $start_time
                    ]);
                    
                    $conflict = $checkConflictStmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($conflict) {
                        // Conflict detected - rollback and show error
                        $pdo->rollBack();
                        $conflictType = ($conflict['room'] === $room) ? 'room' : 'instructor';
                        $conflictDetails = $conflictType === 'room' 
                            ? "Room {$room}" 
                            : "Instructor {$teachers}";
                        $error = "Schedule conflict detected: {$conflictDetails} is already assigned on " . date('F j, Y', strtotime($dateStr)) . " during " . date('g:i A', strtotime($conflict['start_time'])) . " - " . date('g:i A', strtotime($conflict['end_time'])) . ".";
                        throw new Exception($error);
                    }
                    
                    $insertStmt->execute([
                        $course,
                        $department,
                        $teachers,
                        $dateStr,
                        $start_time,
                        $end_time,
                        $room,
                        $semester
                    ]);
                    
                    // Store first schedule ID for notifications
                    if ($firstScheduleId === null) {
                        $firstScheduleId = $pdo->lastInsertId();
                    }
                    
                    $insertCount++;
                }
                
                // Move to next day
                $currentDate->modify('+1 day');
            }
            
            // Commit transaction
            $pdo->commit();
            
            $success = "Schedule created successfully! {$insertCount} class session(s) added.";
            
            // Send notifications to students
            try {
                $stmt = $pdo->prepare("SELECT id FROM user_cred");
                $stmt->execute();
                $students = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                foreach ($students as $student_id) {
                    $days_formatted = implode(', ', array_map(function($day) { return substr($day, 0, 3); }, $repeat_days));
                    $notification_msg = "New class schedule created: {$course} ({$days_formatted}) at " . date('g:i A', strtotime($start_time)) . " in room {$room}";
                    $stmt = $pdo->prepare("INSERT INTO schedule_notifications (student_id, schedule_id, message, created_at) VALUES (?, ?, ?, NOW())");
                    $stmt->execute([$student_id, $firstScheduleId, $notification_msg]);
                }
            } catch (PDOException $e) {
                error_log("Error sending notifications: " . $e->getMessage());
            }
            
        } catch (Exception $e) {
            // Rollback on any error
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Error creating schedule: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Schedule</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { 
            font-family: 'Inter', sans-serif; 
            background: #f5f7fa;
            overflow-x: visible;
            width: 100%;
        }
        .dashboard-container { 
            display: flex; 
            min-height: 100vh;
            width: 100%;
            overflow-x: visible;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 15px 20px;
            width: calc(100% - 250px);
            overflow-x: hidden;
        }
        
        .top-navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 30px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .top-navbar h1 {
            color: white;
            margin: 0 0 15px 0;
            font-size: 1.75rem;
            font-weight: 700;
            text-align: left;
        }
        
        .top-navbar-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: nowrap;
        }
        
        .top-navbar-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }
        
        .top-navbar-btn:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            text-decoration: none;
        }
        .form-container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 40px 32px;
        }
        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: #22c55e;
            margin-bottom: 24px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            font-size: 1rem;
            margin-top: 4px;
        }
        textarea { min-height: 80px; }
        .form-actions {
            display: flex;
            gap: 16px;
            justify-content: flex-end;
            margin-top: 24px;
        }
        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .btn-cancel {
            background: #e2e8f0;
            color: #222;
        }
        .btn-create {
            background: #22c55e;
            color: #fff;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px 18px;
            border-radius: 7px;
            margin-bottom: 18px;
            text-align: center;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 18px;
            border-radius: 7px;
            margin-bottom: 18px;
            text-align: center;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 15px;
            }
            
            .top-navbar {
                padding: 15px 20px;
            }
            
            .top-navbar h1 {
                font-size: 1.4rem;
            }
            
            .top-navbar-buttons {
                flex-direction: column;
            }
            
            .top-navbar-btn {
                width: 100%;
                justify-content: center;
            }
            .form-container {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php require_once '../../UHab/admin/inc/dashboard_sidebar.php'; ?>
        
        <div class="main-content">
            <div class="top-navbar">
                <h1>➕ Create New Schedule</h1>
                <div class="top-navbar-buttons">
                    <a href="dashboard.php" class="top-navbar-btn">📊 Dashboard</a>
                    <a href="create_schedule.php" class="top-navbar-btn">➕ Create Schedule</a>
                    <a href="manage_schedules.php" class="top-navbar-btn">📋 Manage Schedules</a>
                </div>
            </div>

            <div class="form-container">
        <div class="form-title" style="display: none;">Create New Schedule</div>
        <?php if ($success): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php elseif ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
            <div class="form-group">
                <label for="course">Course Name</label>
                <input type="text" id="course" name="course" value="<?php echo htmlspecialchars($course); ?>" required />
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="CSE" <?php echo ($department === 'CSE') ? 'selected' : ''; ?>>CSE</option>
                    <option value="EEE" <?php echo ($department === 'EEE') ? 'selected' : ''; ?>>EEE</option>
                    <option value="BBA" <?php echo ($department === 'BBA') ? 'selected' : ''; ?>>BBA</option>
                    <option value="ENG" <?php echo ($department === 'ENG') ? 'selected' : ''; ?>>ENG</option>
                </select>
            </div>
            <div class="form-group">
                <label for="teachers">Teachers</label>
                <input type="text" id="teachers" name="teachers" value="<?php echo htmlspecialchars($teachers); ?>" required />
            </div>
            <div class="form-group">
                <label for="room">Room</label>
                <input type="text" id="room" name="room" value="<?php echo htmlspecialchars($room); ?>" required />
            </div>
            
            <!-- Date Range for Recurring Schedule -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" required />
                </div>
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" required />
                </div>
            </div>
            
            <!-- Time Range -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="start_time">Start Time</label>
                    <input type="time" id="start_time" name="start_time" value="<?php echo htmlspecialchars($start_time); ?>" required />
                </div>
                <div class="form-group">
                    <label for="end_time">End Time</label>
                    <input type="time" id="end_time" name="end_time" value="<?php echo htmlspecialchars($end_time); ?>" required />
                </div>
            </div>
            
            <!-- Repeat Days -->
            <div class="form-group">
                <label style="margin-bottom: 10px;">Repeat Days</label>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" name="repeat_days[]" value="Monday" <?php echo in_array('Monday', $repeat_days) ? 'checked' : ''; ?> style="width: auto; margin: 0;" />
                        Mon
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" name="repeat_days[]" value="Tuesday" <?php echo in_array('Tuesday', $repeat_days) ? 'checked' : ''; ?> style="width: auto; margin: 0;" />
                        Tue
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" name="repeat_days[]" value="Wednesday" <?php echo in_array('Wednesday', $repeat_days) ? 'checked' : ''; ?> style="width: auto; margin: 0;" />
                        Wed
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" name="repeat_days[]" value="Thursday" <?php echo in_array('Thursday', $repeat_days) ? 'checked' : ''; ?> style="width: auto; margin: 0;" />
                        Thu
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" name="repeat_days[]" value="Friday" <?php echo in_array('Friday', $repeat_days) ? 'checked' : ''; ?> style="width: auto; margin: 0;" />
                        Fri
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" name="repeat_days[]" value="Saturday" <?php echo in_array('Saturday', $repeat_days) ? 'checked' : ''; ?> style="width: auto; margin: 0;" />
                        Sat
                    </label>
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer;">
                        <input type="checkbox" name="repeat_days[]" value="Sunday" <?php echo in_array('Sunday', $repeat_days) ? 'checked' : ''; ?> style="width: auto; margin: 0;" />
                        Sun
                    </label>
                </div>
                <small id="repeat-days-error" style="color: #991b1b; display: none; margin-top: 6px;">Please select at least one day</small>
            </div>
            
            <div class="form-group">
                <label for="semester">Semester</label>
                <select id="semester" name="semester" required>
                    <option value="">Select Semester</option>
                    <option value="1st" <?php echo ($semester === '1st') ? 'selected' : ''; ?>>1st</option>
                    <option value="2nd" <?php echo ($semester === '2nd') ? 'selected' : ''; ?>>2nd</option>
                    <option value="3rd" <?php echo ($semester === '3rd') ? 'selected' : ''; ?>>3rd</option>
                    <option value="4th" <?php echo ($semester === '4th') ? 'selected' : ''; ?>>4th</option>
                    <option value="5th" <?php echo ($semester === '5th') ? 'selected' : ''; ?>>5th</option>
                    <option value="6th" <?php echo ($semester === '6th') ? 'selected' : ''; ?>>6th</option>
                    <option value="7th" <?php echo ($semester === '7th') ? 'selected' : ''; ?>>7th</option>
                    <option value="8th" <?php echo ($semester === '8th') ? 'selected' : ''; ?>>8th</option>
                </select>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:10px;">
                <input type="checkbox" id="reminder" name="reminder" style="width:auto;" />
                <label for="reminder" style="margin:0;">Reminder</label>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Enter schedule description"></textarea>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-cancel" onclick="window.location.href='dashboard.php'">Cancel</button>
                <button type="submit" class="btn btn-create">Deploy Schedule</button>
            </div>
        </form>
        
        <script>
            // Form validation
            document.querySelector('form').addEventListener('submit', function(e) {
                let isValid = true;
                
                // Get form values
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;
                const startTime = document.getElementById('start_time').value;
                const endTime = document.getElementById('end_time').value;
                const repeatDays = document.querySelectorAll('input[name="repeat_days[]"]:checked');
                
                // Clear previous error styles
                document.querySelectorAll('.error-border').forEach(el => el.classList.remove('error-border'));
                
                // Validate End Date >= Start Date
                if (startDate && endDate && endDate < startDate) {
                    alert('End Date must be on or after Start Date');
                    document.getElementById('end_date').style.borderColor = '#ef4444';
                    document.getElementById('start_date').style.borderColor = '#ef4444';
                    isValid = false;
                }
                
                // Validate End Time > Start Time
                if (startTime && endTime && endTime <= startTime) {
                    alert('End Time must be after Start Time');
                    document.getElementById('end_time').style.borderColor = '#ef4444';
                    document.getElementById('start_time').style.borderColor = '#ef4444';
                    isValid = false;
                }
                
                // Validate at least one repeat day is selected
                if (repeatDays.length === 0) {
                    document.getElementById('repeat-days-error').style.display = 'block';
                    isValid = false;
                } else {
                    document.getElementById('repeat-days-error').style.display = 'none';
                }
                
                if (!isValid) {
                    e.preventDefault();
                }
            });
            
            // Reset error styling on input change
            ['start_date', 'end_date', 'start_time', 'end_time'].forEach(id => {
                document.getElementById(id).addEventListener('change', function() {
                    this.style.borderColor = '#e2e8f0';
                });
            });
            
            // Hide repeat days error when a day is checked
            document.querySelectorAll('input[name="repeat_days[]"]').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const checked = document.querySelectorAll('input[name="repeat_days[]"]:checked');
                    if (checked.length > 0) {
                        document.getElementById('repeat-days-error').style.display = 'none';
                    }
                });
            });
        </script>
            </div>
        </div>
    </div>
</body>
</html>