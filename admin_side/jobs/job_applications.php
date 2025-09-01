<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';

// Add CSS for navigation
echo '
<style>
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
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        transition: transform 0.3s ease;
        margin-bottom: 20px;
    }

    .back-button:hover {
        transform: translateY(-2px);
    }
</style>
<div class="nav-bar">
    <div>
        <a href="../index.php" class="back-button">← Back to Admin Dashboard</a>
    </div>
    <div>
        <a href="jobs.php">View All Jobs</a>
        <a href="job_create.php">Create New Job</a>
        <a href="job_applications.php">Job Applications</a>
    </div>
</div>
';

// Create applications table if it doesn't exist (for admin access)
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        job_id INT NOT NULL,
        availability TEXT,
        cover_letter TEXT,
        status VARCHAR(50) DEFAULT 'Pending',
        applied_at DATETIME NOT NULL,
        resume_path VARCHAR(255) NULL
    )");
} catch(PDOException $e) {
    // Table might already exist, continue
}

// Create notifications table if it doesn't exist (for admin access)
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        type VARCHAR(50) NOT NULL,
        message TEXT NOT NULL,
        application_id INT,
        job_id INT,
        created_at DATETIME NOT NULL,
        is_read TINYINT(1) DEFAULT 0
    )");
} catch(PDOException $e) {
    // Table might already exist, continue
}

// Handle status updates
if (isset($_POST['new_status']) && isset($_POST['application_id'])) {
    $application_id = (int)$_POST['application_id'];
    $new_status = $_POST['new_status'];

    try {
        // Get current application details before updating
        $stmt = $pdo->prepare("SELECT a.*, j.title, j.company_name, u.name as student_name FROM applications a JOIN jobs j ON a.job_id = j.id JOIN user_cred u ON a.student_id = u.id WHERE a.id = ?");
        $stmt->execute([$application_id]);
        $application = $stmt->fetch();

        if ($application) {
            // Update application status
            $stmt = $pdo->prepare("UPDATE applications SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$new_status, $application_id]);

            // Create notification for the student
            $notification_message = "Your application for '" . $application['title'] . "' at " . $application['company_name'] . " has been " . strtolower($new_status);
            $stmt = $pdo->prepare("INSERT INTO notifications (student_id, type, message, application_id, job_id, created_at, is_read) VALUES (?, 'status_update', ?, ?, ?, NOW(), 0)");
            $stmt->execute([$application['student_id'], $notification_message, $application_id, $application['job_id']]);

            $success_message = "Application status updated successfully!";
        } else {
            $error_message = "Application not found!";
        }
    } catch(PDOException $e) {
        $error_message = "Error updating status: " . $e->getMessage();
    }
}

// Migrate old resume paths to new format (run once to clean up existing data)
try {
    $stmt = $pdo->prepare("SELECT id, resume_path FROM applications WHERE resume_path LIKE '../../uploads/resumes/%'");
    $stmt->execute();
    $old_records = $stmt->fetchAll();

    foreach ($old_records as $record) {
        $old_path = $record['resume_path'];
        $filename = basename($old_path); // Extract just the filename

        $update_stmt = $pdo->prepare("UPDATE applications SET resume_path = ? WHERE id = ?");
        $update_stmt->execute([$filename, $record['id']]);
    }

    if (count($old_records) > 0) {
        $success_message = "Migrated " . count($old_records) . " old resume path records to new format.";
    }
} catch(PDOException $e) {
    // Ignore migration errors to avoid breaking the page
}

// Get filter parameters
$job_filter = $_GET['job_filter'] ?? 'all';

// Fetch applications with job and student details
try {
    if ($job_filter === 'all') {
        $stmt = $pdo->prepare("
            SELECT a.*, j.title as job_title, j.company_name,
                   u.name as student_name, u.email, u.address, u.phonenum, u.reg_id, u.dob
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            JOIN user_cred u ON a.student_id = u.id
            ORDER BY a.applied_at DESC
        ");
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("
            SELECT a.*, j.title as job_title, j.company_name,
                   u.name as student_name, u.email, u.address, u.phonenum, u.reg_id, u.dob
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            JOIN user_cred u ON a.student_id = u.id
            WHERE j.id = ?
            ORDER BY a.applied_at DESC
        ");
        $stmt->execute([$job_filter]);
    }
    $applications = $stmt->fetchAll();
} catch(PDOException $e) {
    $error_message = "Error fetching applications: " . $e->getMessage();
    $applications = [];
}

// Fetch all jobs for filter dropdown
try {
    $jobs_stmt = $pdo->prepare("SELECT id, title, company_name FROM jobs ORDER BY title");
    $jobs_stmt->execute();
    $jobs = $jobs_stmt->fetchAll();
} catch(PDOException $e) {
    $jobs = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications - Admin Portal</title>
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

        .filter-dropdown {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 1rem;
            color: #4a5568;
            min-width: 200px;
        }

        /* Filters and Search */
        .filters-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .search-container {
            display: flex;
            align-items: center;
            flex: 1;
            max-width: 400px;
        }

        .search-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px 0 0 10px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            border-color: #0bc5ea;
        }

        .search-btn {
            background: #0bc5ea;
            border: none;
            padding: 12px 16px;
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            color: white;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .search-btn:hover {
            background: #0891b2;
        }

        .filter-container {
            display: flex;
            gap: 15px;
        }

        .filter-select {
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            outline: none;
            min-width: 150px;
            transition: border-color 0.3s ease;
        }

        .filter-select:focus {
            border-color: #0bc5ea;
        }

        /* Applications Container */
        .applications-container {
            margin-top: 20px;
        }

        .applications-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 20px;
        }

        /* Application Cards */
        .application-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .application-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .student-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .student-basic-info {
            flex: 1;
        }

        .student-basic-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .student-basic-info p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fef5e7;
            color: #744210;
        }

        .status-reviewed {
            background: #e6fffa;
            color: #234e52;
        }

        .status-shortlisted {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-approved {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-rejected {
            background: #fed7d7;
            color: #742a2a;
        }

        .status-hired {
            background: #d4edda;
            color: #155724;
        }

        .card-body {
            padding: 20px;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-section h4 {
            margin: 0 0 15px 0;
            color: #2d3748;
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
        }

        .info-value {
            color: #2d3748;
            font-size: 0.9rem;
        }

        .job-details h5 {
            margin: 0 0 5px 0;
            color: #2d3748;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .company-name {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .availability-badge {
            background: #e6fffa;
            color: #234e52;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .application-content {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .cover-letter-preview h5 {
            margin: 0 0 8px 0;
            color: #2d3748;
            font-size: 1rem;
            font-weight: 600;
        }

        .cover-letter-preview p {
            margin: 0;
            color: #4a5568;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .resume-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .resume-btn {
            background: #3182ce;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }

        .resume-btn:hover {
            background: #2c5282;
            transform: translateY(-2px);
        }

        .no-resume {
            color: #a0aec0;
            font-size: 0.9rem;
            font-style: italic;
        }

        .view-full-letter-btn {
            background: #e2e8f0;
            color: #4a5568;
            border: none;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            cursor: pointer;
            margin-top: 8px;
            transition: all 0.2s ease;
        }

        .view-full-letter-btn:hover {
            background: #cbd5e0;
            transform: translateY(-1px);
        }

        .card-actions {
            padding: 20px;
            background: #f8f9fa;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }

        .approve-btn {
            background: #48bb78;
            color: white;
        }

        .approve-btn:hover {
            background: #38a169;
            transform: translateY(-2px);
        }

        .reject-btn {
            background: #f56565;
            color: white;
        }

        .reject-btn:hover {
            background: #e53e3e;
            transform: translateY(-2px);
        }

        .profile-btn {
            background: #667eea;
            color: white;
        }

        .profile-btn:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }

        .download-btn {
            background: #3182ce;
            color: white;
        }

        .download-btn:hover {
            background: #2c5282;
            transform: translateY(-2px);
        }

        /* No Applications State */
        .no-applications {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .no-apps-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .no-applications h3 {
            color: #2d3748;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .no-applications p {
            color: #718096;
            font-size: 1rem;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            border-radius: 15px;
            width: 90%;
            max-width: 700px;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .profile-modal {
            max-width: 800px;
        }

        .status-modal {
            max-width: 500px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
        }

        .modal-header h3 {
            margin: 0;
            color: #2d3748;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #718096;
            padding: 5px;
            border-radius: 50%;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            color: #2d3748;
            background: #f1f5f9;
        }

        .profile-content {
            padding: 25px;
        }

        .status-form-container {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3748;
        }

        .status-select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .status-select:focus {
            border-color: #0bc5ea;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-primary, .btn-secondary {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #0bc5ea;
            color: white;
        }

        .btn-primary:hover {
            background: #0891b2;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .filters-section {
                flex-direction: column;
                gap: 15px;
            }

            .search-container {
                max-width: 100%;
            }

            .filter-container {
                width: 100%;
                justify-content: space-between;
            }

            .filter-select {
                min-width: 120px;
                flex: 1;
            }

            .applications-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .card-header {
                padding: 15px;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .student-avatar {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .card-body {
                padding: 15px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .card-actions {
                padding: 15px;
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
            }

            .modal-content {
                margin: 10% auto;
                width: 95%;
            }
        }

        /* Navigation responsive */
        @media (max-width: 768px) {
            .nav-bar {
                padding: 10px 15px;
                flex-direction: column;
                gap: 10px;
            }

            .nav-bar > div {
                width: 100%;
                text-align: center;
            }

            .nav-bar > div:last-child {
                display: flex;
                justify-content: center;
                gap: 10px;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }

            .filters-section {
                padding: 15px;
            }

            .card-header h3 {
                font-size: 1.1rem;
            }

            .info-section h4 {
                font-size: 1rem;
            }

            .action-btn {
                padding: 8px 12px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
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
                <a class="nav-link" href="dashboard.php">
                    📊 Job Dashboard
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="jobs.php">
                    💼 Jobs
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link active" href="job_applications.php">
                    👥 Applications
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="job_create.php">
                    ➕ Create Job
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="page-header">
            <h2 class="page-title">Job Applications</h2>
            <select class="filter-dropdown" onchange="window.location.href='?job_filter=' + this.value">
                <option value="all" <?php echo $job_filter === 'all' ? 'selected' : ''; ?>>All Jobs</option>
                <?php foreach ($jobs as $job): ?>
                    <option value="<?php echo $job['id']; ?>" <?php echo $job_filter == $job['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($job['title']); ?> - <?php echo htmlspecialchars($job['company_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>



        <!-- Filters and Search -->
        <div class="filters-section">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Search by student name or email..." class="search-input">
                <button class="search-btn">🔍</button>
            </div>
            <div class="filter-container">
                <select id="jobFilter" class="filter-select">
                    <option value="all">All Jobs</option>
                    <?php foreach ($jobs as $job): ?>
                        <option value="<?php echo $job['id']; ?>" <?php echo $job_filter == $job['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($job['title']); ?> - <?php echo htmlspecialchars($job['company_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select id="statusFilter" class="filter-select">
                    <option value="all">All Status</option>
                    <option value="Pending">Pending</option>
            
                    <option value="Shortlisted">Shortlisted</option>
                    <option value="Approved">Approved</option>
                    <option value="Rejected">Rejected</option>
    
                </select>
            </div>
        </div>

        <!-- Applications Cards -->
        <div class="applications-container">
            <?php if (empty($applications)): ?>
                <div class="no-applications">
                    <div class="no-apps-icon">📋</div>
                    <h3>No applications found</h3>
                    <p>Applications will appear here once students start applying for jobs.</p>
                </div>
            <?php else: ?>
                <div class="applications-grid">
                    <?php foreach ($applications as $app): ?>
                        <div class="application-card" data-student-name="<?php echo htmlspecialchars(strtolower($app['student_name'])); ?>"
                                                   data-email="<?php echo htmlspecialchars(strtolower($app['email'])); ?>"
                                                   data-job-id="<?php echo $app['job_id']; ?>"
                                                   data-status="<?php echo $app['status']; ?>">
                            <div class="card-header">
                                <div class="student-avatar">
                                    <span><?php echo strtoupper(substr($app['student_name'], 0, 1)); ?></span>
                                </div>
                                <div class="student-basic-info">
                                    <h3 class="student-name"><?php echo htmlspecialchars($app['student_name']); ?></h3>
                                    <p class="student-email"><?php echo htmlspecialchars($app['email']); ?></p>
                                    <p class="applied-date">Applied <?php echo date('M d, Y \a\t g:i A', strtotime($app['applied_at'])); ?></p>
                                </div>
                                <div class="status-badge status-<?php echo strtolower($app['status']); ?>">
                                    <?php echo htmlspecialchars($app['status']); ?>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="info-section">
                                    <h4>🎓 Student Information</h4>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <span class="info-label">Registration ID:</span>
                                            <span class="info-value"><?php echo htmlspecialchars($app['reg_id']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Phone:</span>
                                            <span class="info-value"><?php echo htmlspecialchars($app['phonenum']); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Date of Birth:</span>
                                            <span class="info-value"><?php echo date('M d, Y', strtotime($app['dob'])); ?></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Address:</span>
                                            <span class="info-value"><?php echo htmlspecialchars($app['address']); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-section">
                                    <h4>💼 Job Information</h4>
                                    <div class="job-details">
                                        <h5><?php echo htmlspecialchars($app['job_title']); ?></h5>
                                        <p class="company-name"><?php echo htmlspecialchars($app['company_name']); ?></p>
                                        <div class="availability-badge">
                                            Available: <?php echo htmlspecialchars($app['availability'] ?? 'Not specified'); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-section">
                                    <h4>📝 Application Details</h4>
                                    <div class="application-content">
                                        <div class="cover-letter-preview">
                                            <h5>Cover Letter:</h5>
                                            <p><?php
                                                $cover_letter = $app['cover_letter'] ?? '';
                                                if (strlen($cover_letter) > 100) {
                                                    echo htmlspecialchars(substr($cover_letter, 0, 100)) . '...';
                                                } else {
                                                    echo htmlspecialchars($cover_letter);
                                                }
                                            ?></p>
                                            <?php if (strlen($cover_letter) > 100): ?>
                                                <button class="view-full-letter-btn" onclick="showFullLetter(<?php echo $app['id']; ?>, '<?php echo addslashes($cover_letter); ?>')">
                                                    📖 View Full Letter
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                        <div class="resume-section">
                                            <?php if (!empty($app['resume_path'])): ?>
                                                <?php
                                                // Handle both old and new path formats
                                                $resume_path = $app['resume_path'];

                                                // If path starts with '../../uploads/resumes/', extract just the filename
                                                if (strpos($resume_path, '../../uploads/resumes/') === 0) {
                                                    $filename = basename($resume_path);
                                                    $resume_file_path = '../../uploads/resumes/' . $filename;
                                                } elseif (strpos($resume_path, '../uploads/resumes/') === 0) {
                                                    // Already in new format, but need to adjust for admin directory
                                                    $filename = basename($resume_path);
                                                    $resume_file_path = '../../uploads/resumes/' . $filename;
                                                } else {
                                                    // Just filename, construct full path from admin directory
                                                    $resume_file_path = '../../uploads/resumes/' . $resume_path;
                                                }

                                                if (file_exists($resume_file_path)): ?>
                                                    <a href="<?php echo htmlspecialchars($resume_file_path); ?>" target="_blank" class="resume-btn">
                                                        📄 Download Resume
                                                    </a>
                                                <?php else: ?>
                                                    <span class="no-resume">Resume file not found: <?php echo htmlspecialchars($resume_path); ?> (Path: <?php echo htmlspecialchars($resume_file_path); ?>)</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="no-resume">No resume uploaded</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-actions">
                                <button class="action-btn approve-btn" onclick="updateStatus(<?php echo $app['id']; ?>, 'Pending')">
                                    ⏳ Pending
                                </button>
                                <button class="action-btn profile-btn" onclick="showStudentProfile(<?php echo $app['id']; ?>)">
                                    👤 View Profile
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Student Profile Modal -->
    <div id="studentProfileModal" class="modal">
        <div class="modal-content profile-modal">
            <div class="modal-header">
                <h3>👤 Student Profile</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="profileContent" class="profile-content">
                <!-- Profile content will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Cover Letter Modal -->
    <div id="coverLetterModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>📖 Full Cover Letter</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="coverLetterContent" style="padding: 25px; white-space: pre-line; line-height: 1.6; color: #4a5568;"></div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content status-modal">
            <div class="modal-header">
                <h3>Update Application Status</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="status-form-container">
                <form id="statusUpdateForm" method="POST">
                    <input type="hidden" name="application_id" id="statusApplicationId">
                    <div class="form-group">
                        <label for="newStatus">Select New Status:</label>
                        <select name="new_status" id="newStatus" class="status-select">
                            <option value="Pending">Pending</option>
                            <option value="Reviewed">Reviewed</option>
                            <option value="Shortlisted">Shortlisted</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                            <option value="Hired">Hired</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Update Status</button>
                        <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const jobFilter = document.getElementById('jobFilter');
            const statusFilter = document.getElementById('statusFilter');
            const applicationCards = document.querySelectorAll('.application-card');

            function filterApplications() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedJob = jobFilter.value;
                const selectedStatus = statusFilter.value;

                applicationCards.forEach(card => {
                    const studentName = card.getAttribute('data-student-name');
                    const email = card.getAttribute('data-email');
                    const jobId = card.getAttribute('data-job-id');
                    const status = card.getAttribute('data-status');

                    const matchesSearch = studentName.includes(searchTerm) || email.includes(searchTerm);
                    const matchesJob = selectedJob === 'all' || jobId === selectedJob;
                    const matchesStatus = selectedStatus === 'all' || status === selectedStatus;

                    if (matchesSearch && matchesJob && matchesStatus) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            searchInput.addEventListener('input', filterApplications);
            jobFilter.addEventListener('change', filterApplications);
            statusFilter.addEventListener('change', filterApplications);

            // Status update functions
            window.updateStatus = function(applicationId, newStatus) {
                document.getElementById('statusApplicationId').value = applicationId;
                document.getElementById('newStatus').value = newStatus;
                document.getElementById('statusModal').style.display = 'block';
            };

            // Cover letter modal
            window.showFullLetter = function(applicationId, coverLetter) {
                document.getElementById('coverLetterContent').textContent = coverLetter;
                document.getElementById('coverLetterModal').style.display = 'block';
            };

            // Student profile modal
            window.showStudentProfile = function(applicationId) {
                // Here you would typically fetch student data via AJAX
                // For now, we'll show a placeholder
                const profileContent = document.getElementById('profileContent');
                profileContent.innerHTML = `
                    <div style="text-align: center; padding: 40px;">
                        <h4>Student Profile Details</h4>
                        <p>Application ID: ${applicationId}</p>
                        <p>Full student profile would be loaded here via AJAX</p>
                        <div style="margin-top: 20px;">
                            <h5>📧 Contact Information</h5>
                            <p>Email and phone details would be displayed here</p>
                        </div>
                        <div style="margin-top: 20px;">
                            <h5>📄 Documents</h5>
                            <p>Resume and other documents would be available for download</p>
                        </div>
                    </div>
                `;
                document.getElementById('studentProfileModal').style.display = 'block';
            };

            // Modal close functions
            window.closeModal = function() {
                document.getElementById('studentProfileModal').style.display = 'none';
                document.getElementById('statusModal').style.display = 'none';
                document.getElementById('coverLetterModal').style.display = 'none';
            };

            // Close modals when clicking outside
            window.onclick = function(event) {
                const studentModal = document.getElementById('studentProfileModal');
                const statusModal = document.getElementById('statusModal');
                const coverLetterModal = document.getElementById('coverLetterModal');

                if (event.target == studentModal) {
                    studentModal.style.display = 'none';
                }
                if (event.target == statusModal) {
                    statusModal.style.display = 'none';
                }
                if (event.target == coverLetterModal) {
                    coverLetterModal.style.display = 'none';
                }
            };

            // Status form submission
            document.getElementById('statusUpdateForm').addEventListener('submit', function(e) {
                // Add loading state
                const submitBtn = this.querySelector('.btn-primary');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Updating...';
                submitBtn.disabled = true;

                // Form will submit normally, page will refresh
                setTimeout(() => {
                    this.submit();
                }, 500);
            });

            // Add smooth animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            applicationCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html> 