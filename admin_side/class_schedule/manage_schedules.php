<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}

// Include database connection and access control
require_once '../../db/db.php';
require_once '../../UHab/admin/inc/essentials.php';
adminLogin();

// Handle schedule deletion
if (isset($_POST['delete_schedule'])) {
    $schedule_id = (int)$_POST['schedule_id'];
    try {
        // Start transaction
        $pdo->beginTransaction();

        // First delete related notifications
        $stmt = $pdo->prepare("DELETE FROM schedule_notifications WHERE schedule_id = ?");
        $stmt->execute([$schedule_id]);

        // Delete related student reminders
        $stmt = $pdo->prepare("DELETE FROM student_reminders WHERE schedule_id = ?");
        $stmt->execute([$schedule_id]);

        // Then delete the schedule
        $stmt = $pdo->prepare("DELETE FROM class_schedule WHERE id = ?");
        $stmt->execute([$schedule_id]);

        // Commit transaction
        $pdo->commit();

        $success_message = "Schedule deleted successfully!";
    } catch(PDOException $e) {
        // Rollback on error
        $pdo->rollBack();
        $error_message = "Error deleting schedule: " . $e->getMessage();
    }
}

// Handle multiple search filters
$room_filter = $_GET['room_filter'] ?? '';
$date_filter = $_GET['date_filter'] ?? '';
$course_filter = $_GET['course_filter'] ?? '';
$teacher_filter = $_GET['teacher_filter'] ?? '';
$department_filter = $_GET['department_filter'] ?? '';
$semester_filter = $_GET['semester_filter'] ?? '';
$section_filter = $_GET['section_filter'] ?? '';

$search_query = 'SELECT * FROM class_schedule WHERE 1=1';
$params = [];

if (!empty($room_filter)) {
    $search_query .= ' AND room LIKE ?';
    $params[] = '%' . $room_filter . '%';
}

if (!empty($date_filter)) {
    $search_query .= ' AND schedule_date = ?';
    $params[] = $date_filter;
}

if (!empty($course_filter)) {
    $search_query .= ' AND course_name LIKE ?';
    $params[] = '%' . $course_filter . '%';
}

if (!empty($teacher_filter)) {
    $search_query .= ' AND teacher_name LIKE ?';
    $params[] = '%' . $teacher_filter . '%';
}

if (!empty($department_filter)) {
    $search_query .= ' AND department LIKE ?';
    $params[] = '%' . $department_filter . '%';
}

if (!empty($semester_filter)) {
    $search_query .= ' AND semester = ?';
    $params[] = $semester_filter;
}

if (!empty($section_filter)) {
    $search_query .= ' AND section = ?';
    $params[] = $section_filter;
}

$search_query .= ' ORDER BY schedule_date, start_time';

$stmt = $pdo->prepare($search_query);
$stmt->execute($params);
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique values for dropdowns
$departments = $pdo->query('SELECT DISTINCT department FROM class_schedule ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);
$teachers = $pdo->query('SELECT DISTINCT teacher_name FROM class_schedule ORDER BY teacher_name')->fetchAll(PDO::FETCH_COLUMN);
$courses = $pdo->query('SELECT DISTINCT course_name FROM class_schedule ORDER BY course_name')->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedules</title>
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
        .container { 
            width: 100%; 
            background: #fff; 
            border-radius: 12px; 
            box-shadow: 0 2px 12px rgba(0,0,0,0.07); 
            padding: 25px;
            overflow-x: visible;
        }
        
        /* Table wrapper with horizontal scroll */
        .table-wrapper {
            overflow-x: auto;
            overflow-y: visible;
            margin-top: 15px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            position: relative;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Custom scrollbar styling for better visibility */
        .table-wrapper::-webkit-scrollbar {
            height: 14px;
        }
        
        .table-wrapper::-webkit-scrollbar-track {
            background: #f8f9fa;
            border-radius: 0;
            border-top: 1px solid #dee2e6;
        }
        
        .table-wrapper::-webkit-scrollbar-thumb {
            background: #6c757d;
            border-radius: 7px;
            border: 2px solid #f8f9fa;
        }
        
        .table-wrapper::-webkit-scrollbar-thumb:hover {
            background: #495057;
        }
        h1 { font-size: 2rem; font-weight: 700; color: #06b6d4; margin-bottom: 24px; text-align: center; }

        /* Search Section */
        .search-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .search-section h3 {
            margin: 0 0 15px 0;
            color: #2d3748;
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 12px;
        }

        .search-group {
            display: flex;
            flex-direction: column;
        }

        .search-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 4px;
            font-size: 0.85rem;
        }

        .search-input, .search-select {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.85rem;
            color: #4a5568;
            background: white;
            transition: border-color 0.3s ease;
        }

        .search-input:focus, .search-select:focus {
            outline: none;
            border-color: #0bc5ea;
            box-shadow: 0 0 0 3px rgba(11, 197, 234, 0.1);
        }

        .search-actions {
            display: flex;
            gap: 10px;
            align-items: end;
        }

        .search-btn {
            padding: 8px 18px;
            background: linear-gradient(135deg, #0bc5ea, #0891b2);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 197, 234, 0.3);
        }

        .clear-btn {
            padding: 8px 18px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .clear-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
        }

        .clear-btn:hover {
            background: #5a6268;
            color: white;
            text-decoration: none;
        }

        .schedules-table { 
            width: 100%; 
            min-width: 900px; /* Ensure table has minimum width for horizontal scroll */
            border-collapse: collapse; 
            margin: 0;
            font-size: 0.9rem;
        }
        .schedules-table th, .schedules-table td { 
            padding: 12px 14px; 
            text-align: left; 
            border-bottom: 1px solid #e9ecef; 
        }
        .schedules-table th { 
            background: #f8f9fa; 
            font-weight: 600; 
            color: #495057;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .schedules-table tr:hover { 
            background: #f8f9fa; 
        }

        .btn { 
            padding: 8px 16px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: 600; 
            text-decoration: none; 
            display: inline-block;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .btn-danger { 
            background: #dc3545 !important; 
            color: white !important; 
        }
        .btn-danger:hover { 
            background: #c82333 !important; 
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
        }
        .btn-success { 
            background: #28a745 !important; 
            color: white !important; 
        }
        .btn-success:hover { 
            background: #218838 !important; 
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
        }
        .btn-primary { 
            background: #007bff !important; 
            color: white !important; 
        }
        .btn-primary:hover { 
            background: #0056b3 !important; 
            color: white !important; 
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
        }

        .alert { 
            padding: 10px 14px; 
            border-radius: 8px; 
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .no-schedules { 
            text-align: center; 
            padding: 30px; 
            color: #6c757d; 
            font-size: 1rem; 
        }

        .results-info {
            background: #e9ecef;
            padding: 8px 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.85rem;
            color: #495057;
            display: inline-block;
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
            .container { margin: 0; padding: 20px 16px; }
            .search-form {
                grid-template-columns: 1fr;
            }
            .search-actions {
                flex-direction: column;
            }
            .search-btn, .clear-btn {
                width: 100%;
            }

            /* Responsive header */
            .container > div:first-child {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .container > div:first-child h1 {
                margin-bottom: 0;
            }

            .container > div:first-child .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php require_once '../../UHab/admin/inc/dashboard_sidebar.php'; ?>
        
        <div class="main-content">
            <div class="top-navbar">
                <h1>📋 Manage Class Schedules</h1>
                <div class="top-navbar-buttons">
                    <a href="dashboard.php" class="top-navbar-btn">📊 Dashboard</a>
                    <a href="create_schedule.php" class="top-navbar-btn">➕ Create Schedule</a>
                    <a href="manage_schedules.php" class="top-navbar-btn">📋 Manage Schedules</a>
                </div>
            </div>

            <div class="container">

        <!-- Search and Filter Section -->
        <div class="search-section">
            <h3>🔍 Filter Schedules</h3>
            <form method="GET" class="search-form">
                <div class="search-group">
                    <label class="search-label" for="room_filter">Room</label>
                    <input type="text" id="room_filter" name="room_filter" class="search-input"
                           placeholder="e.g., 101, Lab-1" value="<?php echo htmlspecialchars($room_filter); ?>">
                </div>

                <div class="search-group">
                    <label class="search-label" for="date_filter">Date</label>
                    <input type="date" id="date_filter" name="date_filter" class="search-input"
                           value="<?php echo htmlspecialchars($date_filter); ?>">
                </div>

                <div class="search-group">
                    <label class="search-label" for="course_filter">Course</label>
                    <select id="course_filter" name="course_filter" class="search-select">
                        <option value="">All Courses</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo htmlspecialchars($course); ?>" <?php echo $course_filter === $course ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="search-group">
                    <label class="search-label" for="teacher_filter">Teacher</label>
                    <select id="teacher_filter" name="teacher_filter" class="search-select">
                        <option value="">All Teachers</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?php echo htmlspecialchars($teacher); ?>" <?php echo $teacher_filter === $teacher ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($teacher); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="search-group">
                    <label class="search-label" for="department_filter">Department</label>
                    <select id="department_filter" name="department_filter" class="search-select">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department); ?>" <?php echo $department_filter === $department ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($department); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="search-group">
                    <label class="search-label" for="semester_filter">Semester</label>
                    <select id="semester_filter" name="semester_filter" class="search-select">
                        <option value="">All Semesters</option>
                        <?php 
                        $semesters = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th'];
                        foreach ($semesters as $sem): ?>
                            <option value="<?php echo htmlspecialchars($sem); ?>" <?php echo $semester_filter === $sem ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sem); ?> Semester
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>



                <div class="search-actions">
                    <button type="submit" class="search-btn">🔍 Search</button>
                    <a href="manage_schedules.php" class="clear-btn">Clear Filters</a>
                </div>
            </form>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Results Info -->
        <?php if (!empty($room_filter) || !empty($date_filter) || !empty($course_filter) || !empty($teacher_filter) || !empty($department_filter) || !empty($semester_filter) || !empty($section_filter)): ?>
            <div class="results-info">
                📊 Showing <?php echo count($schedules); ?> schedule(s) matching your filters
            </div>
        <?php endif; ?>

        <?php if (empty($schedules)): ?>
            <div class="no-schedules">
                No schedules found.
                <?php if (!empty($room_filter) || !empty($date_filter) || !empty($course_filter) || !empty($teacher_filter) || !empty($department_filter) || !empty($semester_filter) || !empty($section_filter)): ?>
                    <a href="manage_schedules.php" class="btn btn-success" style="margin-left: 10px;">Clear Filters</a>
                <?php else: ?>
                    <a href="create_schedule.php" class="btn btn-success" style="margin-left: 10px;">Create First Schedule</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="schedules-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Teacher</th>
                            <th>Room</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedules as $schedule): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($schedule['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($schedule['teacher_name']); ?></td>
                                <td><?php echo htmlspecialchars($schedule['room']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($schedule['schedule_date'])); ?></td>
                                <td><?php echo date('g:i A', strtotime($schedule['start_time'])) . ' - ' . date('g:i A', strtotime($schedule['end_time'])); ?></td>
                                <td><?php echo htmlspecialchars($schedule['department']); ?></td>
                                <td><?php echo isset($schedule['semester']) ? htmlspecialchars($schedule['semester']) : '1st'; ?></td>
                                <td>
                                    <div style="display: flex; gap: 8px; flex-wrap: nowrap; min-width: 150px;">
                                        <a href="edit_schedule.php?id=<?php echo $schedule['id']; ?>" class="btn btn-primary" style="background: #007bff; color: white;">Edit</a>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this schedule?')">
                                            <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                                            <button type="submit" name="delete_schedule" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
            </div>
        </div>
    </div>
    
</body>
</html>