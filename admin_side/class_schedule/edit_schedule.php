<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../UHab/admin/index.php');
    exit;
}
require_once '../../db/db.php';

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
    if ($course && $department && $teacher && $date && $start_time && $end_time && $room) {
        try {
            $stmt = $pdo->prepare('UPDATE class_schedule SET course_name=?, department=?, teacher_name=?, schedule_date=?, start_time=?, end_time=?, room=? WHERE id=?');
            $stmt->execute([$course, $department, $teacher, $date, $start_time, $end_time, $room, $id]);
            header('Location: manage_schedules.php');
            exit;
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
            $notification_msg = "Class schedule updated: {$schedule['course_name']} on " . date('F j, Y', strtotime($schedule['schedule_date'])) . " at " . date('g:i A', strtotime($schedule['start_time'])) . " in room {$schedule['room']}";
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
    <style>
        body { background: #f5f7fa; }
        .form-container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); padding: 40px 32px; }
        .form-title { font-size: 2rem; font-weight: 700; color: #06b6d4; margin-bottom: 24px; text-align: center; }
        .form-group { margin-bottom: 18px; }
        label { font-weight: 600; margin-bottom: 6px; display: block; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 7px; font-size: 1rem; margin-top: 4px; }
        .form-actions { display: flex; gap: 16px; justify-content: flex-end; margin-top: 24px; }
        .btn { padding: 12px 28px; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: background 0.2s, color 0.2s; }
        .btn-cancel { background: #e2e8f0; color: #222; }
        .btn-update { background: #06b6d4; color: #fff; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 18px; border-radius: 7px; margin-bottom: 18px; text-align: center; }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-title">Edit Schedule</div>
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
            <div class="form-actions">
                <button type="button" class="btn btn-cancel" onclick="window.location.href='manage_schedules.php'">Cancel</button>
                <button type="submit" class="btn btn-update">Update Schedule</button>
            </div>
        </form>
    </div>
</body>
</html>