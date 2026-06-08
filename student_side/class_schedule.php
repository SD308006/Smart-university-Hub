<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: student/base.php');
    exit;
}
require_once '../db/db.php';
require_once './class_schedule/links.php';

// Determine view mode
$view = $_GET['view'] ?? 'all';

// Handle filters/search
$search = trim($_GET['search'] ?? '');
$department = trim($_GET['department'] ?? '');
$semester = trim($_GET['semester'] ?? '');
$section = trim($_GET['section'] ?? '');

$where = "WHERE 1=1";
$params = [];

if ($view === 'daily') {
    $where .= " AND DATE(schedule_date) = CURDATE()";
} elseif ($view === 'weekly') {
    $where .= " AND schedule_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
} else {
    $where .= " AND schedule_date >= CURDATE()";
}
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
    $where .= " AND semester = ?";
    $params[] = $semester;
}
if ($section) {
    $where .= " AND section = ?";
    $params[] = $section;
}

$stmt = $pdo->prepare("SELECT * FROM class_schedule $where ORDER BY schedule_date, start_time");
$stmt->execute($params);
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique departments for filter dropdown
$departments = $pdo->query("SELECT DISTINCT department FROM class_schedule ORDER BY department")->fetchAll(PDO::FETCH_COLUMN);

// Prepare data for calendar view
function groupSchedulesByDate($schedules) {
    $calendar = [];
    foreach ($schedules as $sch) {
        $calendar[$sch['schedule_date']][] = $sch;
    }
    ksort($calendar);
    return $calendar;
}
$calendarData = groupSchedulesByDate($schedules);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Schedules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .schedule-card { border-left: 5px solid #2563eb; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 24px 20px; margin-bottom: 24px; }
        .schedule-title { font-size: 1.3rem; font-weight: 700; }
        .schedule-dept { color: #2563eb; font-weight: 600; }
        .schedule-status { background: #2563eb; color: #fff; border-radius: 20px; padding: 2px 16px; font-size: 0.95rem; font-weight: 600; margin-left: 10px; }
        .main-title { font-size: 2rem; font-weight: 700; color: #222; margin-bottom: 24px; text-align: center; }
        .main-btn-group { display: flex; gap: 10px; justify-content: center; margin-bottom: 24px; }
        .btn-toggle { font-weight: 600; border-radius: 8px; border: none; padding: 10px 28px; font-size: 1.1rem; }
        .btn-toggle.active, .btn-toggle:active { background: #2563eb; color: #fff; }
        .btn-toggle:not(.active) { background: #e0e7ff; color: #2563eb; }
        .calendar-table { width: 100%; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); margin-bottom: 24px; }
        .calendar-table th, .calendar-table td { padding: 12px; border-bottom: 1px solid #e5e7eb; }
        .calendar-table th { background: #2563eb; color: #fff; font-weight: 600; }
        .calendar-date { font-weight: 600; color: #2563eb; }
        /* Resume Analyzer Styles */
        .resume-analyzer-container {
            margin-top: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        #resumeAnalyzerBtn {
            background: #2563eb;
            color: #fff;
        }
        #resumeAnalyzerBtn:hover {
            background: #1d4ed8;
        }
        @media (max-width: 767px) {
            .schedule-card { padding: 16px 8px; }
            .schedule-title { font-size: 1.1rem; }
            .main-title { font-size: 1.3rem; }
            .main-btn-group { flex-direction: column; align-items: stretch; }
            .resume-analyzer-container iframe {
                height: 500px;
            }
        }
    </style>
</head>
<body style="background:#f5f7fa;">
<?php include_student_schedule_navigation($view !== 'all' ? $view : ''); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="main-title text-start" style="text-align:left;">Class Schedules</div>
        <div class="main-btn-group justify-content-end">
            <a href="class_schedule.php?view=all" class="btn btn-toggle<?php if($view==='all') echo ' active'; ?>">Browse All</a>
            <a href="class_schedule.php?view=weekly" class="btn btn-toggle<?php if($view==='weekly') echo ' active'; ?>">Weekly View</a>
            <a href="class_schedule.php?view=daily" class="btn btn-toggle<?php if($view==='daily') echo ' active'; ?>">Daily View</a>
            <button id="resumeAnalyzerBtn" class="btn btn-toggle">Resume Analyzer</button>
        </div>
    </div>
    
    <!-- Resume Analyzer iframe container -->
    <div id="resumeAnalyzerContainer" class="resume-analyzer-container" style="display: none;">
        <iframe src="http://127.0.0.1:5001/analyzer" frameborder="0" width="100%" height="600px"></iframe>
    </div>
    <div class="mb-4 p-3 bg-white rounded shadow-sm d-flex flex-wrap align-items-center justify-content-between">
        <form class="d-flex flex-wrap gap-2 w-100 justify-content-center" method="get">
            <input type="hidden" name="view" value="<?php echo htmlspecialchars($view); ?>">
            <input type="text" class="form-control search-bar" name="search" placeholder="Search by course, teacher" value="<?php echo htmlspecialchars($search); ?>">
            <select class="form-select filter-bar" name="department">
                <option value="">All Departments</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo htmlspecialchars($dept); ?>" <?php if($department===$dept) echo 'selected'; ?>><?php echo htmlspecialchars($dept); ?></option>
                <?php endforeach; ?>
            </select>
            <select class="form-select filter-bar" name="semester">
                <option value="">All Semesters</option>
                <?php 
                $semesters = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th'];
                foreach ($semesters as $sem): ?>
                    <option value="<?php echo $sem; ?>" <?php if($semester===$sem) echo 'selected'; ?>><?php echo $sem; ?></option>
                <?php endforeach; ?>
            </select>
            <select class="form-select filter-bar" name="section">
                <option value="">All Sections</option>
                <?php 
                $sections = ['A', 'B', 'C', 'D'];
                foreach ($sections as $sec): ?>
                    <option value="<?php echo $sec; ?>" <?php if($section===$sec) echo 'selected'; ?>><?php echo $sec; ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Filter</button>
        </form>
    </div>
    <?php if ($view === 'weekly' || $view === 'daily'): ?>
        <div class="view-header mb-3">
            <h3 class="text-center">
                <?php if ($view === 'daily'): ?>
                    Today's Schedule (<?php echo date('F j, Y'); ?>)
                <?php else: ?>
                    Weekly Schedule (<?php echo date('F j'); ?> - <?php echo date('F j', strtotime('+7 days')); ?>)
                <?php endif; ?>
            </h3>
        </div>
        <table class="calendar-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Course</th>
                    <th>Department</th>
                    <th>Time</th>
                    <th>Room</th>
                    <th>Teacher</th>
                    <th>Semester</th>
                    <th>Section</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($schedules)): ?>
                    <tr><td colspan="8" class="text-center">No schedules found.</td></tr>
                <?php else: ?>
                    <?php foreach ($schedules as $sch): ?>
                    <tr>
                        <td class="calendar-date"><?php echo date('D, M j', strtotime($sch['schedule_date'])); ?></td>
                        <td><?php echo htmlspecialchars($sch['course_name']); ?></td>
                        <td><?php echo htmlspecialchars($sch['department']); ?></td>
                        <td><?php echo substr($sch['start_time'],0,5); ?> - <?php echo substr($sch['end_time'],0,5); ?></td>
                        <td><?php echo htmlspecialchars($sch['room']); ?></td>
                        <td><?php echo htmlspecialchars($sch['teacher_name']); ?></td>
                        <td><?php echo htmlspecialchars($sch['semester'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($sch['section'] ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
    
    <script>
        document.getElementById('resumeAnalyzerBtn').addEventListener('click', function() {
            const container = document.getElementById('resumeAnalyzerContainer');
            if (container.style.display === 'none') {
                container.style.display = 'block';
                this.style.background = '#1d4ed8';
            } else {
                container.style.display = 'none';
                this.style.background = '#2563eb';
            }
        });
    </script>
    <div class="row">
        <?php if (empty($schedules)): ?>
            <div class="col-12"><div class="alert alert-info">No schedules found.</div></div>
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
                    <div class="mb-1">Semester: <?php echo htmlspecialchars($sch['semester'] ?? 'N/A'); ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>