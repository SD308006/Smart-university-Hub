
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

// Only superadmin, job_manager, and employee_admin can access
if (!isSuperAdmin() && !isJobManager() && !isEmployeeAdmin()) {
    header('Location: ../../UHab/admin/dashboard.php');
    exit;
}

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 20px;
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
        
        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <?php require_once '../../UHab/admin/inc/dashboard_sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Top Navigation Bar -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 15px 30px; border-radius: 10px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <h1 style="color: white; margin: 0; font-size: 1.75rem; font-weight: 700;">✏️ Edit Job Post</h1>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="jobs.php" style="background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    💼 View All Jobs
                </a>
                <a href="job_create.php" style="background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    ➕ Create New Job
                </a>
                <a href="job_applications.php" style="background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    👥 Job Applications
                </a>
            </div>
        </div>
    
    <div class="container">
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Job Edit Form -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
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
                    <textarea id="job_description" name="job_description" class="form-control" rows="6"
                              placeholder="Describe the job role, responsibilities, and what you're looking for..." required><?php echo htmlspecialchars($job_data['description'] ?? $_POST['job_description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="requirements" class="form-label">Requirements</label>
                    <textarea id="requirements" name="requirements" class="form-control" rows="6"
                              placeholder="List the required skills, education, experience, etc...."><?php echo htmlspecialchars($job_data['requirements'] ?? $_POST['requirements'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="application_deadline" class="form-label required">Application Deadline</label>
                    <input type="date" id="application_deadline" name="application_deadline" class="form-control" 
                           value="<?php echo htmlspecialchars($job_data['deadline'] ?? $_POST['application_deadline'] ?? ''); ?>" required>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-success btn-lg">Update Job Post</button>
                    <a href="jobs.php" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
            </div>
        </div>
    </div>
    </div> <!-- Close main-content -->
</div> <!-- Close dashboard-container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Show toast notifications if there are messages
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($success_message)): ?>
                showToast('<?php echo addslashes($success_message); ?>', 'success');
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                showToast('<?php echo addslashes($error_message); ?>', 'error');
            <?php endif; ?>
        });

        // Add toast container
        const toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    </script>
</body>
</html>