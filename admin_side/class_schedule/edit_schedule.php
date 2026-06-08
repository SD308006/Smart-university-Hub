<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}
require_once '../../db/db.php';
require_once '../../UHab/admin/inc/essentials.php';
adminLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: manage_schedules.php');
    exit;
}
$id = intval($_GET['id']);

// Fetch schedule
$stmt = $pdo->prepare('SELECT * FROM class_schedule WHERE id = ?');
$stmt->execute([$id]);
$schedule = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$schedule) {
    header('Location: manage_schedules.php');
    exit;
}

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = trim($_POST['course'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $teacher = trim($_POST['teacher'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');
    $room = trim($_POST['room'] ?? '');
    $semester = trim($_POST['semester'] ?? '1st');
    if ($course && $department && $teacher && $date && $start_time && $end_time && $room && $semester) {
        try {
            // Check for conflicts before updating
            // Exclude the current schedule being edited (id != ?)
            // Checks for overlapping time ranges where:
            // - Same schedule_date
            // - (Same room OR same teacher)
            // - Time ranges overlap: start_time < existing_end_time AND end_time > existing_start_time
            $checkConflictStmt = $pdo->prepare("
                SELECT id, room, teacher_name, schedule_date, start_time, end_time 
                FROM class_schedule 
                WHERE schedule_date = ? 
                AND id != ?
                AND (
                    room = ? OR teacher_name = ?
                )
                AND (
                    start_time < ? AND end_time > ?
                )
                LIMIT 1
            ");
            
            // Parameters: schedule_date, current_id, room, teacher_name, end_time, start_time
            $checkConflictStmt->execute([
                $date,
                $id,
                $room,
                $teacher,
                $end_time,
                $start_time
            ]);
            
            $conflict = $checkConflictStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($conflict) {
                // Conflict detected - show error and don't update
                $conflictType = ($conflict['room'] === $room) ? 'room' : 'instructor';
                $conflictDetails = $conflictType === 'room' 
                    ? "Room {$room}" 
                    : "Instructor {$teacher}";
                $error = "Schedule conflict detected: {$conflictDetails} is already assigned on " . date('F j, Y', strtotime($date)) . " during " . date('g:i A', strtotime($conflict['start_time'])) . " - " . date('g:i A', strtotime($conflict['end_time'])) . ".";
            } else {
                // No conflict - proceed with update
                $stmt = $pdo->prepare('UPDATE class_schedule SET course_name=?, department=?, teacher_name=?, schedule_date=?, start_time=?, end_time=?, room=?, semester=? WHERE id=?');
                $stmt->execute([$course, $department, $teacher, $date, $start_time, $end_time, $room, $semester, $id]);
                header('Location: manage_schedules.php');
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}

// Send notifications for updates
if (isset($schedule) && !$error) {
    try {
        // Get all students
        $stmt = $pdo->prepare("SELECT id FROM user_cred");
        $stmt->execute();
        $students = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Create notification for each student
        foreach ($students as $student_id) {
            $semester_info = isset($schedule['semester']) ? "{$schedule['semester']} Semester" : "1st Semester";
            $notification_msg = "Class schedule updated: {$schedule['course_name']} ($semester_info) on " . date('F j, Y', strtotime($schedule['schedule_date'])) . " at " . date('g:i A', strtotime($schedule['start_time'])) . " in room {$schedule['room']}";
            $stmt = $pdo->prepare("INSERT INTO schedule_notifications (student_id, schedule_id, message, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$student_id, $id, $notification_msg]);
        }
    } catch (PDOException $e) {
        // Log error but don't stop the process
        error_log("Error sending update notifications: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Schedule</title>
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
            overflow-x: visible;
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
        .form-title { font-size: 2rem; font-weight: 700; color: #06b6d4; margin-bottom: 24px; text-align: center; }
        .form-group { margin-bottom: 18px; }
        label { font-weight: 600; margin-bottom: 6px; display: block; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 7px; font-size: 1rem; margin-top: 4px; }
        .form-actions { display: flex; gap: 16px; justify-content: flex-end; margin-top: 24px; }
        .btn { padding: 12px 28px; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: background 0.2s, color 0.2s; }
        .btn-cancel { background: #e2e8f0; color: #222; }
        .btn-update { background: #06b6d4; color: #fff; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 18px; border-radius: 7px; margin-bottom: 18px; text-align: center; }
        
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
                <h1>✏️ Edit Schedule</h1>
                <div class="top-navbar-buttons">
                    <a href="dashboard.php" class="top-navbar-btn">📊 Dashboard</a>
                    <a href="create_schedule.php" class="top-navbar-btn">➕ Create Schedule</a>
                    <a href="manage_schedules.php" class="top-navbar-btn">📋 Manage Schedules</a>
                </div>
            </div>

            <div class="form-container">
        <div class="form-title" style="display: none;">Edit Schedule</div>
        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
            <div class="form-group">
                <label for="course">Course Name</label>
                <input type="text" id="course" name="course" value="<?php echo htmlspecialchars($schedule['course_name']); ?>" required />
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="CSE" <?php if($schedule['department']==='CSE') echo 'selected'; ?>>CSE</option>
                    <option value="EEE" <?php if($schedule['department']==='EEE') echo 'selected'; ?>>EEE</option>
                    <option value="BBA" <?php if($schedule['department']==='BBA') echo 'selected'; ?>>BBA</option>
                    <option value="ENG" <?php if($schedule['department']==='ENG') echo 'selected'; ?>>ENG</option>
                </select>
            </div>
            <div class="form-group">
                <label for="teacher">Teacher Name</label>
                <input type="text" id="teacher" name="teacher" value="<?php echo htmlspecialchars($schedule['teacher_name']); ?>" required />
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($schedule['schedule_date']); ?>" required />
            </div>
            <div class="form-group">
                <label for="start_time">Start Time</label>
                <input type="time" id="start_time" name="start_time" value="<?php echo htmlspecialchars($schedule['start_time']); ?>" required />
            </div>
            <div class="form-group">
                <label for="end_time">End Time</label>
                <input type="time" id="end_time" name="end_time" value="<?php echo htmlspecialchars($schedule['end_time']); ?>" required />
            </div>
            <div class="form-group">
                <label for="room">Room</label>
                <input type="text" id="room" name="room" value="<?php echo htmlspecialchars($schedule['room']); ?>" required />
            </div>
            <div class="form-group">
                <label for="semester">Semester</label>
                <select id="semester" name="semester" required>
                    <?php
                    $semesters = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th'];
                    foreach ($semesters as $sem):
                        $selected = (isset($schedule['semester']) && $schedule['semester'] === $sem) ? 'selected' : ($sem === '1st' ? 'selected' : '');
                    ?>
                        <option value="<?php echo $sem; ?>" <?php echo $selected; ?>><?php echo $sem; ?> Semester</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-cancel" onclick="window.location.href='manage_schedules.php'">Cancel</button>
                <button type="submit" class="btn btn-update">Update Schedule</button>
            </div>
        </form>
            </div>
        </div>
    </div>
</body>
</html>