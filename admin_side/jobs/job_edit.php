
<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';

$success_message = '';
$error_message = '';
$job_data = [];

// Get job ID from URL parameter
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// If no job ID provided, redirect to jobs list
if (!$job_id) {
    header('Location: /Final_year/admin_side/jobs/jobs.php');
    exit;
}

// Fetch job data for editing
try {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->execute([$job_id]);
    $job_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // If job not found, redirect to jobs list
    if (!$job_data) {
        header('Location: /Final_year/admin_side/jobs/jobs.php');
        exit;
    }
} catch(PDOException $e) {
    $error_message = "Error fetching job: " . $e->getMessage();
}

// Handle job update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['job_title']);
    $company_name = trim($_POST['company_name']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $salary = trim($_POST['salary_range']);
    $description = trim($_POST['job_description']);
    $requirements = trim($_POST['requirements']);
    $deadline = trim($_POST['application_deadline']);
    
    // Validation
    if (empty($title) || empty($company_name) || empty($category) || empty($description) || empty($deadline)) {
        $error_message = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE jobs 
                SET title = ?, company_name = ?, description = ?, deadline = ?, category = ?, location = ?, salary = ?, requirements = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $title, $company_name, $description, $deadline, $category, $location, $salary, $requirements, $job_id
            ]);
            
            $success_message = "Job updated successfully!";
            
            // Refresh job data after update
            $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
            $stmt->execute([$job_id]);
            $job_data = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            $error_message = "Error updating job: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job Post - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }
        
        .admin-header {
            background: white;
            padding: 20px 30px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .admin-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin: 0;
        }
        
        .welcome-section {
            margin: 20px 0;
        }
        
        .welcome-text {
            color: #4a5568;
            font-size: 1.1rem;
        }
        
        .admin-name {
            color: #3182ce;
            font-weight: 600;
        }
        
        .status-online {
            color: #38a169;
            font-weight: 600;
        }
        
        .nav-tabs {
            border: none;
            margin-top: 20px;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: #4a5568;
            font-weight: 500;
            padding: 12px 20px;
            margin-right: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-tabs .nav-link.active {
            background-color: #0bc5ea;
            color: white;
        }
        
        .nav-tabs .nav-link:hover {
            background-color: #e6fffa;
        }
        
        .main-content {
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin: 0;
        }
        
        .welcome-admin {
            color: #4a5568;
            font-size: 1.1rem;
        }
        
        .job-form-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 1rem;
        }
        
        .form-label.required::after {
            content: " *";
            color: #e53e3e;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            color: #4a5568;
            background-color: white;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #0bc5ea;
            box-shadow: 0 0 0 3px rgba(11, 197, 234, 0.1);
        }
        
        .form-control::placeholder {
            color: #a0aec0;
        }
        
        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            color: #4a5568;
            background-color: white;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 16px;
            appearance: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        .form-select:focus {
            outline: none;
            border-color: #0bc5ea;
            box-shadow: 0 0 0 3px rgba(11, 197, 234, 0.1);
        }
        
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-success {
            background: #38a169;
            color: white;
        }
        
        .btn-success:hover {
            background: #2f855a;
            color: white;
            text-decoration: none;
        }
        
        .btn-primary {
            background: #3182ce;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2c5aa0;
            color: white;
            text-decoration: none;
        }
        
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
            padding: 15px 20px;
        }
        
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        
        .alert-danger {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #feb2b2;
        }
        
        .nav-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .nav-bar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .nav-bar a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .back-button {
            background-color: white;
            color: #667eea;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .back-button:hover {
            background-color: #f0f0f0;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .admin-header {
                padding: 15px 20px;
            }
            
            .admin-title {
                font-size: 1.5rem;
            }
            
            .main-content {
                padding: 20px;
            }
            
            .page-header {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .job-form-container {
                padding: 25px;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="nav-bar">
        <div>
            <a href="/Final_year/admin_side/index.php" class="back-button">← Back to Admin Dashboard</a>
        </div>
        <div>
            <a href="/Final_year/admin_side/jobs/jobs.php">View All Jobs</a>
            <a href="/Final_year/admin_side/jobs/job_create.php">Create New Job</a>
            <a href="/Final_year/admin_side/jobs/job_applications.php">Job Applications</a>
        </div>
    </div>

    <!-- Admin Header -->
    <div class="admin-header">
        <h1 class="admin-title">ADMIN PORTAL</h1>
        <div class="welcome-section">
            <p class="welcome-text">
                Welcome back, <span class="admin-name">Sudipta</span> • 
                System Status: <span class="status-online">ONLINE</span>
            </p>
        </div>
        
        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="/Final_year/admin_side/jobs/dashboard.php">
                    📊 Job Dashboard
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link active" href="/Final_year/admin_side/jobs/jobs.php">
                    💼 Jobs
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="/Final_year/admin_side/jobs/job_applications.php">
                    👥 Applications
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="/Final_year/admin_side/jobs/job_create.php">
                    ➕ Create Job
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h2 class="page-title">Edit Job Post</h2>
            <span class="welcome-admin">Welcome, admin</span>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Job Edit Form -->
        <div class="job-form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="job_title" class="form-label required">Job Title</label>
                    <input type="text" id="job_title" name="job_title" class="form-control" 
                           value="<?php echo htmlspecialchars($job_data['title'] ?? $_POST['job_title'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="company_name" class="form-label required">Company Name</label>
                    <input type="text" id="company_name" name="company_name" class="form-control" 
                           value="<?php echo htmlspecialchars($job_data['company_name'] ?? $_POST['company_name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="category" class="form-label required">Category</label>
                    <select id="category" name="category" class="form-select" required>
                        <option value="">Select a category</option>
                        <option value="Full-time" <?php echo ($_POST['category'] ?? $job_data['category'] ?? '') === 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                        <option value="Part-time" <?php echo ($_POST['category'] ?? $job_data['category'] ?? '') === 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
                        <option value="Contract" <?php echo ($_POST['category'] ?? $job_data['category'] ?? '') === 'Contract' ? 'selected' : ''; ?>>Contract</option>
                        <option value="Remote" <?php echo ($_POST['category'] ?? $job_data['category'] ?? '') === 'Remote' ? 'selected' : ''; ?>>Remote</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" id="location" name="location" class="form-control" 
                           placeholder="e.g. Sylhet, Dhaka or Remote"
                           value="<?php echo htmlspecialchars($job_data['location'] ?? $_POST['location'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="salary_range" class="form-label">Salary Range</label>
                    <input type="text" id="salary_range" name="salary_range" class="form-control" 
                           placeholder="e.g. 50,000 - 70,000 or 25/hour"
                           value="<?php echo htmlspecialchars($job_data['salary'] ?? $_POST['salary_range'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="job_description" class="form-label required">Job Description</label>
                    <textarea id="job_description" name="job_description" class="form-control" 
                              placeholder="Describe the job role, responsibilities, and what you're looking for..." required><?php echo htmlspecialchars($job_data['description'] ?? $_POST['job_description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="requirements" class="form-label">Requirements</label>
                    <textarea id="requirements" name="requirements" class="form-control" 
                              placeholder="List the required skills, education, experience, etc...."><?php echo htmlspecialchars($job_data['requirements'] ?? $_POST['requirements'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="application_deadline" class="form-label required">Application Deadline</label>
                    <input type="date" id="application_deadline" name="application_deadline" class="form-control" 
                           value="<?php echo htmlspecialchars($job_data['deadline'] ?? $_POST['application_deadline'] ?? ''); ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Update Job Post</button>
                    <a href="/Final_year/admin_side/jobs/jobs.php" class="btn btn-primary">View All Jobs</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>