<?php
session_start();
if (!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    header('Location: ../../UHab/admin/index.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';

// Handle job deletion
if (isset($_POST['delete_job'])) {
    $job_id = (int)$_POST['job_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
        $stmt->execute([$job_id]);
        $success_message = "Job deleted successfully!";
    } catch(PDOException $e) {
        $error_message = "Error deleting job: " . $e->getMessage();
    }
}

// Get filter parameters
$status_filter = $_GET['status_filter'] ?? 'all';
$company_filter = $_GET['company_filter'] ?? 'all';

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

try {
    $where_conditions = [];
    $params = [];

    if ($status_filter !== 'all') {
        if ($status_filter === 'Active') {
            $where_conditions[] = "j.deadline >= CURDATE()";
        } else if ($status_filter === 'Expired') {
            $where_conditions[] = "j.deadline < CURDATE()";
        }
    }

    if ($company_filter !== 'all') {
        $where_conditions[] = "j.company_name = ?";
        $params[] = $company_filter;
    }

    $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

    $query = "
        SELECT j.*,
               COUNT(a.id) as application_count,
               COUNT(CASE WHEN a.status = 'Pending' THEN 1 END) as pending_count,
               COUNT(CASE WHEN a.status = 'Approved' THEN 1 END) as approved_count,
               COUNT(CASE WHEN a.status = 'Rejected' THEN 1 END) as rejected_count
        FROM jobs j
        LEFT JOIN applications a ON j.id = a.job_id
        $where_clause
        GROUP BY j.id
        ORDER BY j.created_at DESC
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $jobs = $stmt->fetchAll();
} catch(PDOException $e) {
    $error_message = "Error fetching jobs: " . $e->getMessage();
    $jobs = [];
}

// Fetch unique companies for filter
try {
    $companies_stmt = $pdo->prepare("SELECT DISTINCT company_name FROM jobs ORDER BY company_name");
    $companies_stmt->execute();
    $companies = $companies_stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $companies = [];
}

// Get statistics
try {
    $active_jobs = $pdo->query("SELECT COUNT(*) FROM jobs WHERE deadline >= CURDATE()")->fetchColumn();
    $total_applications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
    $pending_applications = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'Pending'")->fetchColumn();
    $approved_applications = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'Approved'")->fetchColumn();
} catch(PDOException $e) {
    $active_jobs = 0;
    $total_applications = 0;
    $pending_applications = 0;
    $approved_applications = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Management - Admin Portal</title>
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
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin: 0;
        }
        
        .filters-section {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-dropdown {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 1rem;
            color: #4a5568;
            min-width: 150px;
        }
        
        .create-job-btn {
            background: linear-gradient(135deg, #0bc5ea, #00b5d8);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .create-job-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(11, 197, 234, 0.3);
            color: white;
            text-decoration: none;
        }
        
        .jobs-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .table-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .table-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .jobs-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .jobs-table th {
            background: #f8f9fa;
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .jobs-table td {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        
        .job-title {
            font-weight: 600;
            color: #2d3748;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        
        .company-name {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .job-description {
            color: #4a5568;
            font-size: 0.9rem;
            line-height: 1.5;
            margin: 10px 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .job-details {
            font-size: 0.9rem;
            color: #4a5568;
        }
        
        .detail-label {
            font-weight: 600;
            color: #2d3748;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-active {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .status-expired {
            background: #fed7d7;
            color: #742a2a;
        }
        
        .application-stats {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .stat-item {
            background: #f7fafc;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .stat-total {
            background: #e6fffa;
            color: #22543d;
        }
        
        .stat-pending {
            background: #fef5e7;
            color: #744210;
        }
        
        .stat-approved {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .stat-rejected {
            background: #fed7d7;
            color: #742a2a;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .btn-view {
            background: #0bc5ea;
            color: white;
        }
        
        .btn-view:hover {
            background: #0891b2;
            color: white;
        }
        
        .btn-edit {
            background: #f6ad55;
            color: white;
        }
        
        .btn-edit:hover {
            background: #ed8936;
            color: white;
        }
        
        .btn-delete {
            background: #f56565;
            color: white;
        }
        
        .btn-delete:hover {
            background: #e53e3e;
            color: white;
        }
        
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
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
                align-items: stretch;
            }
            
            .filters-section {
                flex-direction: column;
            }
            
            .jobs-table {
                font-size: 0.9rem;
            }
            
            .jobs-table th,
            .jobs-table td {
                padding: 10px;
            }
            
            .application-stats {
                flex-direction: column;
                gap: 5px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
        }
        
        @media (max-width: 480px) {
            .jobs-table table {
                font-size: 0.8rem;
            }
            
            .jobs-table th,
            .jobs-table td {
                padding: 8px 5px;
            }
            
            .job-title {
                font-size: 1rem;
            }
            
            .job-description {
                font-size: 0.8rem;
            }
            
            .status-badge {
                padding: 4px 8px;
                font-size: 0.7rem;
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
                <a class="nav-link" href="jobs.php">
                    📊 Job Dashboard
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link active" href="jobs.php">
                    💼 Jobs
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" href="job_applications.php">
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
            <h2 class="page-title">Job Management</h2>
            <div class="filters-section">
                <select class="filter-dropdown" onchange="window.location.href='?status_filter=' + encodeURIComponent(this.value) + '&company_filter=' + encodeURIComponent('<?php echo htmlspecialchars($company_filter); ?>')">
                    <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Status</option>
                    <option value="Active" <?php echo $status_filter === 'Active' ? 'selected' : ''; ?>>Active</option>
                    <option value="Expired" <?php echo $status_filter === 'Expired' ? 'selected' : ''; ?>>Expired</option>
                </select>
                
                <select class="filter-dropdown" onchange="window.location.href='?status_filter=' + encodeURIComponent('<?php echo htmlspecialchars($status_filter); ?>') + '&company_filter=' + encodeURIComponent(this.value)">
                    <option value="all" <?php echo $company_filter === 'all' ? 'selected' : ''; ?>>All Companies</option>
                    <?php foreach ($companies as $company): ?>
                        <option value="<?php echo htmlspecialchars($company); ?>" <?php echo $company_filter === $company ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($company); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <a href="job_create.php" class="create-job-btn">
                    ➕ Create Job
                </a>
            </div>
        </div>

        <!-- Jobs Table -->
        <div class="jobs-table">
            <div class="table-header">
                <h3>All Jobs (<?php echo count($jobs); ?> jobs)</h3>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Job Details</th>
                            <th>Job Info</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Applications</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($jobs)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #718096;">
                                    No jobs found
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td>
                                        <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                                        <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
                                        <div class="job-description"><?php echo htmlspecialchars($job['description']); ?></div>
                                    </td>
                                    <td>
                                        <div class="job-details">
                                            <div><span class="detail-label">Category:</span> <?php echo htmlspecialchars($job['category']); ?></div>
                                            <div><span class="detail-label">Salary:</span> <?php echo htmlspecialchars($job['salary']); ?></div>
                                            <div><span class="detail-label">Location:</span> <?php echo htmlspecialchars($job['location']); ?></div>
                                            <div><span class="detail-label">Requirements:</span> <?php echo htmlspecialchars($job['requirements']); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="job-details">
                                            <div><span class="detail-label">Posted:</span> <?php echo date('M d, Y', strtotime($job['created_at'])); ?></div>
                                            <div><span class="detail-label">Deadline:</span> <?php echo date('M d, Y', strtotime($job['deadline'])); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                        $is_expired = strtotime($job['deadline']) < time();
                                        $status_class = $is_expired ? 'status-expired' : 'status-active';
                                        $status_text = $is_expired ? 'EXPIRED' : 'ACTIVE';
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="application-stats">
                                            <span class="stat-item stat-total"><?php echo $job['application_count']; ?> Total</span>
                                            <span class="stat-item stat-pending"><?php echo $job['pending_count']; ?> Pending</span>
                                            <span class="stat-item stat-approved"><?php echo $job['approved_count']; ?> Approved</span>
                                            <span class="stat-item stat-rejected"><?php echo $job['rejected_count']; ?> Rejected</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="job_applications.php?job_filter=<?php echo $job['id']; ?>" class="btn-action btn-view" title="View Applications">
                                                👥 View
                                            </a>
                                            <a href="job_edit.php?id=<?php echo $job['id']; ?>" class="btn-action btn-edit" title="Edit Job">
                                                ✏️ Edit
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this job?')">
                                                <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                                <button type="submit" name="delete_job" class="btn-action btn-delete" title="Delete Job">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
