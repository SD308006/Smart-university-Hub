<?php
session_start();
if (!isset($_SESSION['uName']) || !isset($_SESSION['user_id'])) {
    header('Location: student/access.php');
    exit;
}
require_once '../db/db.php';

// Fetch student's department
$stmt = $pdo->prepare('SELECT department FROM user_cred WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$student_dept = $stmt->fetchColumn();

if (!$student_dept) {
    $schedules = [];
} else {
    $stmt = $pdo->prepare('SELECT * FROM class_schedule WHERE department = ? AND schedule_date >= CURDATE() ORDER BY schedule_date, start_time');
    $stmt->execute([$student_dept]);
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .schedule-card { border-left: 5px solid #22c55e; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 24px 20px; margin-bottom: 24px; }
        .schedule-title { font-size: 1.3rem; font-weight: 700; }
        .schedule-dept { color: #22c55e; font-weight: 600; }
        .schedule-status { background: #22c55e; color: #fff; border-radius: 20px; padding: 2px 16px; font-size: 0.95rem; font-weight: 600; margin-left: 10px; }
        .schedule-meta { color: #555; font-size: 1rem; margin-bottom: 6px; }
        @media (max-width: 767px) {
            .schedule-card { padding: 16px 8px; }
            .schedule-title { font-size: 1.1rem; }
        }
    </style>
</head>
<body style="background:#f5f7fa;">
<?php include 'student/header.php'; ?>
<div class="container py-4">
    <div class="mb-4 p-3 bg-white rounded shadow-sm">
        <h3 class="mb-0">My Schedules</h3>
    </div>
    <div class="row">
        <?php if (empty($schedules)): ?>
            <div class="col-12"><div class="alert alert-info">No schedules found for your department.</div></div>
        <?php endif; ?>
        <?php foreach ($schedules as $sch): ?>
            <div class="col-md-6 col-lg-4">
                <div class="schedule-card mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <span class="schedule-title"><?php echo htmlspecialchars($sch['course_name']); ?></span>
                        <span class="schedule-status ms-2">ACTIVE</span>
                    </div>
                    <div class="schedule-dept mb-1"><?php echo htmlspecialchars($sch['department']); ?></div>
                    <div class="schedule-meta mb-1">
                        <?php echo date('n/j/Y', strtotime($sch['schedule_date'])); ?> &nbsp; <?php echo substr($sch['start_time'],0,5); ?> - <?php echo substr($sch['end_time'],0,5); ?> &nbsp; Room <?php echo htmlspecialchars($sch['room']); ?>
                    </div>
                    <div class="mb-1">Teacher: <?php echo htmlspecialchars($sch['teacher_name']); ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>