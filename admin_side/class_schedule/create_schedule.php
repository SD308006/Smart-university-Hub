<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../UHab/admin/index.php');
    exit;
}
require_once '../../db/db.php';
require_once 'links.php';

// Handle form submission
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = trim($_POST['course'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $teachers = trim($_POST['teachers'] ?? '');
    $room = trim($_POST['room'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    // Remove semester, reminder, description

    // Split time into start_time and end_time (assuming 1.5 hour class for now)
    $start_time = $time;
    $end_time = date('H:i:s', strtotime($time) + 90*60); // 1.5 hours later

    if ($course && $department && $teachers && $room && $date && $time) {
        try {
            $stmt = $pdo->prepare("INSERT INTO class_schedule (course_name, department, teacher_name, schedule_date, start_time, end_time, room) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $course,
                $department,
                $teachers,
                $date,
                $start_time,
                $end_time,
                $room
            ]);
            $success = 'Schedule created successfully!';
            
            // Send notifications to students in the same department
            try {
                // Get all students
                $stmt = $pdo->prepare("SELECT id FROM user_cred");
                $stmt->execute();
                $students = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Create notification for each student
                foreach ($students as $student_id) {
                    $notification_msg = "New class schedule created: {$course} on " . date('F j, Y', strtotime($date)) . " at " . date('g:i A', strtotime($start_time)) . " in room {$room}";
                    $stmt = $pdo->prepare("INSERT INTO schedule_notifications (student_id, schedule_id, message, created_at) VALUES (?, ?, ?, NOW())");
                    $stmt->execute([$student_id, $pdo->lastInsertId(), $notification_msg]);
                }
            } catch (PDOException $e) {
                // Log error but don't stop the process
                error_log("Error sending notifications: " . $e->getMessage());
            }
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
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
        body { background: #f5f7fa; }
        .form-container {
            max-width: 600px;
            margin: 40px auto;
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
    </style>
</head>
<body>
    <?php include_admin_schedule_navigation('create'); ?>
    <div class="form-container">
        <div class="form-title">Create New Schedule</div>
        <?php if ($success): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php elseif ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
            <div class="form-group">
                <label for="course">Course Name</label>
                <input type="text" id="course" name="course" required />
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="CSE">CSE</option>
                    <option value="EEE">EEE</option>
                    <option value="BBA">BBA</option>
                    <option value="ENG">ENG</option>
                </select>
            </div>
            <div class="form-group">
                <label for="teachers">Teachers</label>
                <input type="text" id="teachers" name="teachers" required />
            </div>
            <div class="form-group">
                <label for="room">Room</label>
                <input type="text" id="room" name="room" required />
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required />
            </div>
            <div class="form-group">
                <label for="time">Time</label>
                <input type="time" id="time" name="time" required />
            </div>
            <div class="form-group">
                <label for="semester">Semester</label>
                <select id="semester" name="semester" required>
                    <option value="">Select Semester</option>
                    <option value="1st">1st</option>
                    <option value="2nd">2nd</option>
                    <option value="3rd">3rd</option>
                    <option value="4th">4th</option>
                    <option value="5th">5th</option>
                    <option value="6th">6th</option>
                    <option value="7th">7th</option>
                    <option value="8th">8th</option>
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
    </div>
</body>
</html>