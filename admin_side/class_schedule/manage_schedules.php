<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';

// Handle schedule deletion
if (isset($_POST['delete_schedule'])) {
    $schedule_id = (int)$_POST['schedule_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM class_schedule WHERE id = ?");
        $stmt->execute([$schedule_id]);
        $success_message = "Schedule deleted successfully!";
    } catch(PDOException $e) {
        $error_message = "Error deleting schedule: " . $e->getMessage();
    }
}

// Handle multiple search filters
$room_filter = $_GET['room_filter'] ?? '';
$date_filter = $_GET['date_filter'] ?? '';
$course_filter = $_GET['course_filter'] ?? '';
$teacher_filter = $_GET['teacher_filter'] ?? '';
$department_filter = $_GET['department_filter'] ?? '';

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
    <style>
        body { background: #f5f7fa; }
        .container { max-width: 1200px; margin: 40px auto; background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); padding: 40px 32px; }
        h1 { font-size: 2rem; font-weight: 700; color: #06b6d4; margin-bottom: 24px; text-align: center; }

        /* Search Section */
        .search-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .search-section h3 {
            margin: 0 0 20px 0;
            color: #2d3748;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .search-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .search-group {
            display: flex;
            flex-direction: column;
        }

        .search-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .search-input, .search-select {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.9rem;
            color: #4a5568;
            background: white;
            transition: border-color 0.3s ease;
        }

        .search-input:focus, .search-select:focus {
            outline: none;
            border-color: #0bc5ea;
        }

        .search-actions {
            display: flex;
            gap: 10px;
            align-items: end;
        }

        .search-btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #0bc5ea, #0891b2);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
        }

        .clear-btn {
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .clear-btn:hover {
            background: #5a6268;
            color: white;
            text-decoration: none;
        }

        .schedules-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .schedules-table th, .schedules-table td { padding: 16px; text-align: left; border-bottom: 1px solid #e9ecef; }
        .schedules-table th { background: #f8f9fa; font-weight: 600; color: #495057; }
        .schedules-table tr:hover { background: #f8f9fa; }

        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; text-decoration: none; display: inline-block; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        .btn-primary { background: #007bff; color: white; }
        .btn-primary:hover { background: #0056b3; color: white; text-decoration: none; }

        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .no-schedules { text-align: center; padding: 40px; color: #6c757d; font-size: 1.1rem; }

        .results-info {
            background: #e9ecef;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #495057;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .container { margin: 20px auto; padding: 20px 16px; }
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
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1>Manage Class Schedules</h1>
            <a href="dashboard.php" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 24px; font-size: 1rem; font-weight: 600; text-decoration: none; color: white; border-radius: 8px; display: flex; align-items: center; gap: 8px; transition: transform 0.3s ease;">
                ← Back to Dashboard
            </a>
        </div>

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
        <?php if (!empty($room_filter) || !empty($date_filter) || !empty($course_filter) || !empty($teacher_filter) || !empty($department_filter)): ?>
            <div class="results-info">
                📊 Showing <?php echo count($schedules); ?> schedule(s) matching your filters
            </div>
        <?php endif; ?>

        <?php if (empty($schedules)): ?>
            <div class="no-schedules">
                No schedules found.
                <?php if (!empty($room_filter) || !empty($date_filter) || !empty($course_filter) || !empty($teacher_filter) || !empty($department_filter)): ?>
                    <a href="manage_schedules.php" class="btn btn-success" style="margin-left: 10px;">Clear Filters</a>
                <?php else: ?>
                    <a href="create_schedule.php" class="btn btn-success" style="margin-left: 10px;">Create First Schedule</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <table class="schedules-table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Department</th>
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
                            <td>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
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
        <?php endif; ?>
    </div>
</body>
</html>