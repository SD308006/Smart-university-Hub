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
            $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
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

// Check if job_id is provided (from jobs.php Applications button)
if (isset($_GET['job_id']) && is_numeric($_GET['job_id'])) {
    $job_filter = $_GET['job_id'];
}

// Build role-based conditions
$role_condition = "";
$role_params = [];

if (!isSuperAdmin()) {
    $admin_company = getAdminCompany();
    if (!empty($admin_company)) {
        $role_condition = " AND j.company_name = ?";
        $role_params = [$admin_company];
    }
}

// Fetch applications with job and student details
try {
    if ($job_filter === 'all') {
        $query = "
            SELECT a.*, j.title as job_title, j.company_name,
                    u.name as student_name, u.email, u.address, u.phonenum, u.reg_id, u.dob
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            JOIN user_cred u ON a.student_id = u.id
            WHERE 1=1" . $role_condition . "
            ORDER BY a.applied_at DESC
        ";
        $stmt = $pdo->prepare($query);
        $stmt->execute($role_params);
    } else {
        $query = "
            SELECT a.*, j.title as job_title, j.company_name,
                    u.name as student_name, u.email, u.address, u.phonenum, u.reg_id, u.dob
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            JOIN user_cred u ON a.student_id = u.id
            WHERE j.id = ?" . $role_condition . "
            ORDER BY a.applied_at DESC
        ";
        $stmt = $pdo->prepare($query);
        $stmt->execute(array_merge([$job_filter], $role_params));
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
    <link rel="stylesheet" href="../css/common.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem;
            margin-bottom: 2rem;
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

        .container {
            max-width: 1200px;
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

        /* Action Buttons - Simple with subtle shadow */
        .resume-btn {
            background: #6b7280;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s ease;
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            cursor: pointer;
        }

        .resume-btn:hover {
            opacity: 0.9;
        }

        .resume-btn i {
            font-size: 1rem;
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

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        /* Responsive adjustments for action buttons */
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
                gap: 8px;
                width: 100%;
            }

            .resume-btn,
            .profile-btn,
            .update-btn {
                width: 100%;
                justify-content: center;
                padding: 12px 18px;
            }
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
            background: #3182ce;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s ease;
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            cursor: pointer;
        }

        .profile-btn:hover {
            opacity: 0.9;
        }

        .profile-btn i {
            font-size: 1rem;
        }

        .update-btn {
            background: #f97316;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s ease;
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
            cursor: pointer;
        }

        .update-btn:hover {
            opacity: 0.9;
        }

        .update-btn i {
            font-size: 1rem;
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
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            animation: fadeIn 0.3s ease;
            overflow-y: auto;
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

        /* PDF Modal Styles */
        .pdf-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            animation: fadeIn 0.3s ease;
        }

        .pdf-modal-content {
            background-color: white;
            margin: 2% auto;
            padding: 0;
            border-radius: 10px;
            width: 90%;
            max-width: 900px;
            height: 90vh;
            position: relative;
            animation: slideIn 0.3s ease;
        }

        .pdf-close {
            position: absolute;
            top: 10px;
            right: 20px;
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10000;
            background: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .pdf-close:hover {
            color: #000;
        }

        .pdf-iframe {
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 10px;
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

            .pdf-modal-content {
                width: 95%;
                height: 80vh;
                margin: 5% auto;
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

            .pdf-modal-content {
                width: 98%;
                height: 70vh;
                margin: 10% auto;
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
            <h1 style="color: white; margin: 0; font-size: 1.75rem; font-weight: 700;">👥 Job Applications</h1>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="jobs.php" style="background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    💼 View All Jobs
                </a>
                <a href="job_create.php" style="background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    ➕ Create New Job
                </a>
                <a href="job_applications.php" style="background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    👥 Job Applications
                </a>
            </div>
        </div>
    
    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filters Section -->
        <div class="mb-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <select class="form-select" onchange="window.location.href='?job_filter=' + this.value">
                        <option value="all" <?php echo $job_filter === 'all' ? 'selected' : ''; ?>>All Jobs</option>
                        <?php foreach ($jobs as $job): ?>
                            <option value="<?php echo $job['id']; ?>" <?php echo $job_filter == $job['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($job['title']); ?> - <?php echo htmlspecialchars($job['company_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <input type="text" id="searchInput" placeholder="Search by student name or email..." class="form-control">
                </div>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table id="applicationsTable" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Applied Date</th>
                        <th>Resume</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                    <tr>
                        <td data-label="Student Name"><?php echo htmlspecialchars($app['student_name']); ?></td>
                        <td data-label="Job Title"><?php echo htmlspecialchars($app['job_title']); ?></td>
                        <td data-label="Company"><?php echo htmlspecialchars($app['company_name']); ?></td>
                        <td data-label="Status">
                            <span class="status-badge status-<?php echo strtolower($app['status']); ?>">
                                <?php echo htmlspecialchars($app['status']); ?>
                            </span>
                        </td>
                        <td data-label="Applied Date"><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                        <td data-label="Resume">
                            <?php if (!empty($app['resume_path'])): ?>
                                <?php
                                $resume_file_path = '../../uploads/resumes/' . basename($app['resume_path']);
                                if (file_exists($resume_file_path)): ?>
                                    <button type="button" class="resume-btn" onclick="showPdfModal('<?php echo htmlspecialchars($resume_file_path); ?>')">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                        <span>View</span>
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td data-label="Actions">
                            <div class="action-buttons">
                                <button type="button" class="update-btn" onclick="updateStatus(<?php echo $app['id']; ?>, '<?php echo $app['status']; ?>')">
                                    <i class="bi bi-lightning-fill"></i>
                                    <span>Update</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center align-items-center p-3 border-top">
                <div id="pagination" class="pagination-buttons">
                    <!-- Pagination buttons will be inserted here by JavaScript -->
                </div>
            </div>
        </div>
    </div> <!-- Close container -->
    </div> <!-- Close main-content -->
</div> <!-- Close dashboard-container -->

<!-- PDF Viewer Modal -->
<div id="pdfModal" class="pdf-modal">
    <div class="pdf-modal-content">
        <span class="pdf-close" onclick="closePdfModal()">&times;</span>
        <iframe id="pdfViewer" class="pdf-iframe"></iframe>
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
                <h3 style="margin: 0; color: #2d3748;">⚡ Update Application Status</h3>
                <button class="modal-close" onclick="closeModal()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: #4a5568;">&times;</button>
            </div>
            <div class="status-form-container" style="padding: 25px;">
                <form id="statusUpdateForm" method="POST" action="">
                    <input type="hidden" name="application_id" id="statusApplicationId">
                    <div class="mb-3">
                        <label for="newStatus" class="form-label" style="font-weight: 600; color: #2d3748;">Select New Status:</label>
                        <select name="new_status" id="newStatus" class="form-select form-select-lg" required style="padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem;">
                            <option value="Pending">⏳ Pending</option>
                            <option value="Approved">✅ Approved</option>
                            <option value="Rejected">❌ Rejected</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()" style="padding: 10px 20px;">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="padding: 10px 20px; background: #0bc5ea; border: none;">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Define functions globally first (before DOMContentLoaded)
        window.updateStatus = function(applicationId, currentStatus) {
            console.log('Update Status clicked:', applicationId, currentStatus);
            const modal = document.getElementById('statusModal');
            const appIdInput = document.getElementById('statusApplicationId');
            const statusSelect = document.getElementById('newStatus');
            
            if (modal && appIdInput && statusSelect) {
                appIdInput.value = applicationId;
                statusSelect.value = currentStatus;
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
                console.log('Modal opened - App ID:', applicationId, 'Status:', currentStatus);
            } else {
                console.error('Modal elements not found:', {
                    modal: !!modal,
                    appIdInput: !!appIdInput,
                    statusSelect: !!statusSelect
                });
            }
        };

        window.closeModal = function() {
            document.getElementById('studentProfileModal').style.display = 'none';
            document.getElementById('statusModal').style.display = 'none';
            document.getElementById('coverLetterModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            console.log('Modal closed');
        };

        window.showStudentProfile = function(applicationId) {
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

        window.showFullLetter = function(applicationId, coverLetter) {
            document.getElementById('coverLetterContent').textContent = coverLetter;
            document.getElementById('coverLetterModal').style.display = 'block';
        };

        window.showPdfModal = function(pdfPath) {
            const modal = document.getElementById('pdfModal');
            const iframe = document.getElementById('pdfViewer');
            if (modal && iframe) {
                iframe.src = pdfPath;
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        };

        window.closePdfModal = function() {
            const modal = document.getElementById('pdfModal');
            const iframe = document.getElementById('pdfViewer');
            if (modal && iframe) {
                modal.style.display = 'none';
                iframe.src = '';
                document.body.style.overflow = 'auto';
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Loaded - Initializing...');
            
            // Search functionality
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const tableRows = document.querySelectorAll('#applicationsTable tbody tr');
                    
                    tableRows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(searchTerm) ? '' : 'none';
                    });
                });
            }

            // Close modals when clicking outside
            window.onclick = function(event) {
                const studentModal = document.getElementById('studentProfileModal');
                const statusModal = document.getElementById('statusModal');
                const coverLetterModal = document.getElementById('coverLetterModal');
                const pdfModal = document.getElementById('pdfModal');

                if (event.target == studentModal) {
                    studentModal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
                if (event.target == statusModal) {
                    statusModal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
                if (event.target == coverLetterModal) {
                    coverLetterModal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
                if (event.target == pdfModal) {
                    closePdfModal();
                }
            };

            // Status form submission
            const statusForm = document.getElementById('statusUpdateForm');
            if (statusForm) {
                statusForm.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('.btn-primary');
                    if (submitBtn) {
                        submitBtn.textContent = 'Updating...';
                        submitBtn.disabled = true;
                    }
                });
            }
        });
    </script>
</body>
</html> 