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

// Initialize filters
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : 'all';
$company_filter = isset($_GET['company_filter']) ? $_GET['company_filter'] : 'all';

// Initialize pagination variables
$records_per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($records_per_page <= 0) $records_per_page = 10;
if ($current_page <= 0) $current_page = 1;

$offset = ($current_page - 1) * $records_per_page;

// Handle job deletion
if (isset($_POST['delete_job'])) {
    $job_id = (int)$_POST['job_id'];
    
    // Check if employee admin can delete this job
    if (!isSuperAdmin()) {
        $admin_company = getAdminCompany();
        if (!empty($admin_company)) {
            try {
                $stmt = $pdo->prepare("SELECT company_name FROM jobs WHERE id = ?");
                $stmt->execute([$job_id]);
                $job = $stmt->fetch();
                if (!$job || $job['company_name'] !== $admin_company) {
                    $error_message = "You don't have permission to delete this job.";
                } else {
                    $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
                    $stmt->execute([$job_id]);
                    $success_message = "Job deleted successfully!";
                }
            } catch(PDOException $e) {
                $error_message = "Error processing request: " . $e->getMessage();
            }
        }
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
            $stmt->execute([$job_id]);
            $success_message = "Job deleted successfully!";
        } catch(PDOException $e) {
            $error_message = "Error deleting job: " . $e->getMessage();
        }
    }
}

try {
    $count_query = "SELECT COUNT(*) as total FROM jobs";
    if (!isSuperAdmin()) {
        $admin_company = getAdminCompany();
        if (!empty($admin_company)) {
            $count_query .= " WHERE company_name = ?";
            $count_params = [$admin_company];
        }
    }
    
    $count_stmt = $pdo->prepare($count_query);
    $count_stmt->execute($count_params ?? []);
    $total_records = (int)$count_stmt->fetch()['total'];
    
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

    if (!isSuperAdmin()) {
        $admin_company = getAdminCompany();
        if (!empty($admin_company)) {
            $where_conditions[] = "j.company_name = ?";
            $params[] = $admin_company;
        }
    }

    $query = "SELECT 
        j.*,
        COALESCE(COUNT(DISTINCT a.id), 0) as application_count,
        COALESCE(SUM(CASE WHEN a.status = 'Pending' THEN 1 ELSE 0 END), 0) as pending_count,
        COALESCE(SUM(CASE WHEN a.status = 'Approved' THEN 1 ELSE 0 END), 0) as approved_count,
        COALESCE(SUM(CASE WHEN a.status = 'Rejected' THEN 1 ELSE 0 END), 0) as rejected_count
    FROM jobs j
    LEFT JOIN applications a ON j.id = a.job_id";
    
    if (!empty($where_conditions)) {
        $query .= " WHERE " . implode(' AND ', $where_conditions);
    }
    
    $query .= " GROUP BY j.id 
                ORDER BY j.created_at DESC 
                LIMIT " . (int)$records_per_page . " 
                OFFSET " . (int)$offset;
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $jobs = $stmt->fetchAll();

    $total_pages = ceil($total_records / $records_per_page);
} catch(PDOException $e) {
    $error_message = "Error fetching jobs: " . $e->getMessage();
    $jobs = [];
    $total_records = 0;
    $total_pages = 0;
}

try {
    $companies_query = "SELECT DISTINCT company_name FROM jobs";
    $companies_params = [];

    if (!isSuperAdmin()) {
        $admin_company = getAdminCompany();
        if (!empty($admin_company)) {
            $companies_query .= " WHERE company_name = ?";
            $companies_params = [$admin_company];
        }
    }

    $companies_query .= " ORDER BY company_name";
    $companies_stmt = $pdo->prepare($companies_query);
    $companies_stmt->execute($companies_params);
    $companies = $companies_stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $companies = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Management - Admin Portal</title>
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

        /* Action Buttons - Simple with subtle shadow */
    .action-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn-action-premium {
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: opacity 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
    }

    .btn-action-premium:hover {
        opacity: 0.9;
    }

    .btn-action-premium i {
        font-size: 1rem;
    }

    /* Applications Button - Blue Gradient */
    .btn-applications {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-applications:hover {
        background: linear-gradient(135deg, #5568d3 0%, #6a3d8f 100%);
        color: white;
    }

    .btn-applications i {
        color: #ffffff;
    }

    /* Edit Button - Orange/Amber Gradient */
    .btn-edit-premium {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .btn-edit-premium:hover {
        background: linear-gradient(135deg, #e084f0 0%, #e4465b 100%);
        color: white;
    }

    .btn-edit-premium i {
        color: #ffffff;
    }

    /* Delete Button - Red Gradient */
    .btn-delete-premium {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: white;
    }

    .btn-delete-premium:hover {
        background: linear-gradient(135deg, #ee5a5a 0%, #dd4a5f 100%);
        color: white;
    }

    .btn-delete-premium i {
        color: #ffffff;
    }

    /* Alternative: More subtle delete button */
    .btn-delete-premium-alt {
        background: linear-gradient(135deg, #ff6b6b 0%, #c92a2a 100%);
        color: white;
    }

    .btn-delete-premium-alt:hover {
        background: linear-gradient(135deg, #ee5a5a 0%, #b82525 100%);
        color: white;
    }

    .btn-delete-premium-alt i {
        color: #ffffff;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
            gap: 8px;
            width: 100%;
        }

        .btn-action-premium {
            width: 100%;
            justify-content: center;
            padding: 12px 18px;
        }
    }

    table td {
        vertical-align: middle;
    }

    .responsive-table {
        width: 100%;
        border-collapse: collapse;
    }

    .responsive-table th,
    .responsive-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e9ecef;
    }

    .responsive-table th {
        background: #f8f9fa;
        font-weight: 600;
        color: #4a5568;
    }

    .responsive-table tbody tr:hover {
        background: #f8f9fa;
    }

    .company-logo {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 8px;
    }

    .job-actions {
        display: flex;
        gap: 8px;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .status-active {
        background: #c6f6d5;
        color: #22543d;
    }

    .status-expired {
        background: #fed7d7;
        color: #742a2a;
    }
    
    .job-title {
        font-weight: 600;
        margin-bottom: 4px;
    }
    
    .company-name {
        font-weight: 500;
    }
    
    .stat-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
        margin-right: 4px;
    }
    
    .search-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        font-size: 0.95rem;
    }
    
    .table-header {
        padding: 15px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }
    
    .pagination-info {
        color: #6c757d;
        font-size: 0.9rem;
    }
    </style>
</head>
<body>
<div class="dashboard-container">
    <?php require_once '../../UHab/admin/inc/dashboard_sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Top Navigation Bar -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 15px 30px; border-radius: 10px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <h1 style="color: white; margin: 0; font-size: 1.75rem; font-weight: 700;">📊 Job Management</h1>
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

        <div class="filters-section mb-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <select class="form-select" onchange="window.location.href='?status_filter=' + this.value + '&company_filter=<?php echo urlencode($company_filter); ?>&per_page=<?php echo $records_per_page; ?>'">
                        <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Status</option>
                        <option value="Active" <?php echo $status_filter === 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Expired" <?php echo $status_filter === 'Expired' ? 'selected' : ''; ?>>Expired</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" onchange="window.location.href='?status_filter=<?php echo urlencode($status_filter); ?>&company_filter=' + this.value + '&per_page=<?php echo $records_per_page; ?>'">
                        <option value="all" <?php echo $company_filter === 'all' ? 'selected' : ''; ?>>All Companies</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?php echo htmlspecialchars($company); ?>" <?php echo $company_filter === $company ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($company); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="job_create.php" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Create New Job
                    </a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="table-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <input type="text" id="jobSearch" class="search-input" placeholder="Search jobs...">
                    </div>
                    <div class="col-md-6 text-md-end">
                        <select class="form-select d-inline-block w-auto" onchange="window.location.href='?page=1&per_page=' + this.value + '&status_filter=<?php echo urlencode($status_filter); ?>&company_filter=<?php echo urlencode($company_filter); ?>'">
                            <option value="10" <?php echo $records_per_page == 10 ? 'selected' : ''; ?>>10 per page</option>
                            <option value="25" <?php echo $records_per_page == 25 ? 'selected' : ''; ?>>25 per page</option>
                            <option value="50" <?php echo $records_per_page == 50 ? 'selected' : ''; ?>>50 per page</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Job Details</th>
                            <th>Status</th>
                            <th>Applications</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($jobs)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                    No jobs found
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jobs as $job): 
                                $is_expired = strtotime($job['deadline']) < time();
                            ?>
                                <tr>
                                    <td data-label="Company">
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if (!empty($job['company_logo'])): ?>
                                                <img src="../../<?php echo htmlspecialchars($job['company_logo']); ?>" 
                                                     alt="<?php echo htmlspecialchars($job['company_name']); ?>" 
                                                     class="company-logo">
                                            <?php endif; ?>
                                            <div>
                                                <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Job Details">
                                        <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                                        <div class="text-muted mb-1"><?php echo htmlspecialchars($job['category']); ?> • <?php echo htmlspecialchars($job['location']); ?></div>
                                        <div class="small text-muted">
                                            Posted: <?php echo date('M d, Y', strtotime($job['created_at'])); ?> • 
                                            Deadline: <?php echo date('M d, Y', strtotime($job['deadline'])); ?>
                                        </div>
                                    </td>
                                    <td data-label="Status">
                                        <span class="status-badge <?php echo $is_expired ? 'status-expired' : 'status-active'; ?>">
                                            <?php echo $is_expired ? 'Expired' : 'Active'; ?>
                                        </span>
                                    </td>
                                    <td data-label="Applications">
                                        <div class="stats-container">
                                            <span class="stat-badge bg-primary text-white">
                                                <?php echo $job['application_count']; ?> Total
                                            </span>
                                            <?php if ($job['pending_count'] > 0): ?>
                                                <span class="stat-badge bg-warning text-dark">
                                                    <?php echo $job['pending_count']; ?> Pending
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="job_applications.php?job_id=<?php echo $job['id']; ?>" 
                                               class="btn-action-premium btn-applications">
                                                <i class="bi bi-people-fill"></i> 
                                                <span>Applications</span>
                                            </a>
                                            <a href="job_edit.php?id=<?php echo $job['id']; ?>" 
                                               class="btn-action-premium btn-edit-premium">
                                                <i class="bi bi-pencil-fill"></i> 
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this job?');">
                                                <input type="hidden" name="delete_job" value="1">
                                                <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                                <button type="submit" class="btn-action-premium btn-delete-premium-alt">
                                                    <i class="bi bi-trash-fill"></i> 
                                                    <span>Delete</span>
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

            <?php if ($total_pages > 1): ?>
                <div class="d-flex justify-content-between align-items-center p-3 border-top">
                    <div class="pagination-info">
                        Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $records_per_page, $total_records); ?> 
                        of <?php echo $total_records; ?> jobs
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <?php if ($current_page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo ($current_page - 1); ?>&per_page=<?php echo $records_per_page; ?>&status_filter=<?php echo urlencode($status_filter); ?>&company_filter=<?php echo urlencode($company_filter); ?>">
                                        Previous
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php
                            $start_page = max(1, $current_page - 2);
                            $end_page = min($total_pages, $current_page + 2);

                            for ($i = $start_page; $i <= $end_page; $i++): ?>
                                <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&per_page=<?php echo $records_per_page; ?>&status_filter=<?php echo urlencode($status_filter); ?>&company_filter=<?php echo urlencode($company_filter); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($current_page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo ($current_page + 1); ?>&per_page=<?php echo $records_per_page; ?>&status_filter=<?php echo urlencode($status_filter); ?>&company_filter=<?php echo urlencode($company_filter); ?>">
                                        Next
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>
    </div> <!-- Close main-content -->
</div> <!-- Close dashboard-container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('jobSearch');
        const tableRows = document.querySelectorAll('tbody tr');

        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();

            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    });
</script>
</body>
</html>
