<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../UHab/admin/index.php');
    exit;
}

// Include database connection
require_once '../db/db.php';

// Fetch data from all tables
try {
    // Jobs
    $jobs_stmt = $pdo->query("SELECT * FROM jobs ORDER BY created_at DESC");
    $jobs = $jobs_stmt->fetchAll();
    
    // Applications
    $applications_stmt = $pdo->query("SELECT * FROM applications ORDER BY applied_at DESC");
    $applications = $applications_stmt->fetchAll();
    
    // Students
    $students_stmt = $pdo->query("SELECT * FROM students ORDER BY created_at DESC");
    $students = $students_stmt->fetchAll();
    
    // User credentials (students)
    $user_cred_stmt = $pdo->query("SELECT * FROM user_cred ORDER BY datentime DESC");
    $user_cred = $user_cred_stmt->fetchAll();
    
} catch(PDOException $e) {
    $error_message = "Error fetching data: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Test - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
            padding: 20px;
        }
        .data-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .data-section h3 {
            color: #2d3748;
            margin-bottom: 15px;
        }
        .table {
            font-size: 0.9rem;
        }
        .table th {
            background: #f8f9fa;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Database Test - Showing Your Data</h1>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <!-- Jobs Data -->
        <div class="data-section">
            <h3>📋 Jobs Table (<?php echo count($jobs); ?> records)</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Salary</th>
                            <th>Deadline</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $job): ?>
                            <tr>
                                <td><?php echo $job['id']; ?></td>
                                <td><?php echo htmlspecialchars($job['title']); ?></td>
                                <td><?php echo htmlspecialchars($job['company_name']); ?></td>
                                <td><?php echo htmlspecialchars($job['category']); ?></td>
                                <td><?php echo htmlspecialchars($job['location']); ?></td>
                                <td><?php echo htmlspecialchars($job['salary']); ?></td>
                                <td><?php echo $job['deadline']; ?></td>
                                <td><?php echo $job['created_at']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Applications Data -->
        <div class="data-section">
            <h3>📝 Applications Table (<?php echo count($applications); ?> records)</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student ID</th>
                            <th>Job ID</th>
                            <th>Status</th>
                            <th>Availability</th>
                            <th>Applied At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td><?php echo $app['id']; ?></td>
                                <td><?php echo $app['student_id']; ?></td>
                                <td><?php echo $app['job_id']; ?></td>
                                <td><span class="badge bg-<?php echo $app['status'] === 'Approved' ? 'success' : ($app['status'] === 'Rejected' ? 'danger' : 'warning'); ?>"><?php echo $app['status']; ?></span></td>
                                <td><?php echo htmlspecialchars($app['availability']); ?></td>
                                <td><?php echo $app['applied_at']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Students Data -->
        <div class="data-section">
            <h3>🎓 Students Table (<?php echo count($students); ?> records)</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>CGPA</th>
                            <th>Semester</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo $student['student_id']; ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><?php echo htmlspecialchars($student['department']); ?></td>
                                <td><?php echo $student['cgpa']; ?></td>
                                <td><?php echo $student['semester']; ?></td>
                                <td><?php echo $student['created_at']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- User Credentials Data -->
        <div class="data-section">
            <h3>👤 User Credentials Table (<?php echo count($user_cred); ?> records)</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($user_cred as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['phonenum']); ?></td>
                                <td><?php echo htmlspecialchars($user['address']); ?></td>
                                <td><span class="badge bg-<?php echo $user['status'] ? 'success' : 'danger'; ?>"><?php echo $user['status'] ? 'Active' : 'Inactive'; ?></span></td>
                                <td><?php echo $user['datentime']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="jobs.php" class="btn btn-primary">Back to Job Dashboard</a>
        </div>
    </div>
</body>
</html> 