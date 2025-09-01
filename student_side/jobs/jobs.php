<?php
session_start();

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    header('Location: ../UHab/student/base.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';

// Search and filter functionality
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? sanitize_input($_GET['category']) : '';
$location_filter = isset($_GET['location']) ? sanitize_input($_GET['location']) : '';
$company_filter = isset($_GET['company']) ? sanitize_input($_GET['company']) : '';

// Build query with filters
$where_conditions = ["deadline >= CURDATE()"]; // Only show active jobs
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(title LIKE ? OR company_name LIKE ? OR description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if (!empty($category_filter)) {
    $where_conditions[] = "category = ?";
    $params[] = $category_filter;
}

if (!empty($location_filter)) {
    $where_conditions[] = "location LIKE ?";
    $params[] = "%$location_filter%";
}

if (!empty($company_filter)) {
    $where_conditions[] = "company_name = ?";
    $params[] = $company_filter;
}

$where_clause = implode(" AND ", $where_conditions);

// Fetch jobs
try {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE $where_clause ORDER BY created_at DESC");
    $stmt->execute($params);
    $jobs = $stmt->fetchAll();
} catch(PDOException $e) {
    $error_message = "Error fetching jobs: " . $e->getMessage();
}

// Get unique categories, locations, and companies for filters
try {
    $categories = $pdo->query("SELECT DISTINCT category FROM jobs WHERE deadline >= CURDATE() ORDER BY category")->fetchAll();
    $locations = $pdo->query("SELECT DISTINCT location FROM jobs WHERE deadline >= CURDATE() AND location IS NOT NULL AND location != '' ORDER BY location")->fetchAll();
    $companies = $pdo->query("SELECT DISTINCT company_name FROM jobs WHERE deadline >= CURDATE() ORDER BY company_name")->fetchAll();
} catch(PDOException $e) {
    // Handle error silently
}

$student_id = $_SESSION['uId'] ?? 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs - UniVerse</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 10px;
            color: white;
        }
        .search-filter {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        .form-label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        .form-control {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        @media (max-width: 768px) {
            .jobs-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .filter-row {
                grid-template-columns: 1fr;
            }
            
            .job-header {
                flex-direction: column;
                gap: 10px;
            }
            
            .job-actions {
                flex-direction: column;
                gap: 10px;
            }
        }
        .job-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .job-card:hover {
            transform: translateY(-5px);
        }
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        .job-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .company-name {
            color: #667eea;
            font-weight: 500;
        }
        .job-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 8px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
        }
        .job-details {
            margin-bottom: 15px;
        }
        .job-detail {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            color: #666;
            font-size: 14px;
        }
        .job-detail i {
            margin-right: 8px;
            color: #667eea;
        }
        .job-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .job-actions {
            display: flex;
            gap: 10px;
        }
        .btn-sm {
            padding: 8px 16px;
            font-size: 14px;
        }
        .no-jobs {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        .no-jobs h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <?php include 'links.php'; ?>
    <?php include_job_navigation('browse'); ?>

    <div class="container">
        <div class="header">
            <h1>Job Opportunities</h1>
            <p>Discover exciting career opportunities and apply for your dream job</p>
        </div>
        <!-- Search and Filter -->
        <div class="search-filter">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="search" class="form-label">Search Jobs</label>
                        <input type="text" id="search" name="search" class="form-control" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search by title, company, or description...">
                    </div>
                    
                    <div class="filter-group">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-control">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                        <?php echo ($category_filter == $cat['category']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="location" class="form-label">Location</label>
                        <select id="location" name="location" class="form-control">
                            <option value="">All Locations</option>
                            <?php foreach ($locations as $loc): ?>
                                <option value="<?php echo htmlspecialchars($loc['location']); ?>" 
                                        <?php echo ($location_filter == $loc['location']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($loc['location']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="company" class="form-label">Company</label>
                        <select id="company" name="company" class="form-control">
                            <option value="">All Companies</option>
                            <?php foreach ($companies as $comp): ?>
                                <option value="<?php echo htmlspecialchars($comp['company_name']); ?>" 
                                        <?php echo ($company_filter == $comp['company_name']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($comp['company_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Search Jobs</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Jobs Grid -->
        <?php if (empty($jobs)): ?>
            <div class="no-jobs">
                <h3>No jobs found</h3>
                <p>Try adjusting your search criteria or check back later for new opportunities.</p>
            </div>
        <?php else: ?>
            <div class="jobs-grid">
                <?php foreach ($jobs as $job): ?>
                    <div class="job-card">
                        <div class="job-header">
                            <div>
                                <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                                <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
                            </div>
                            <span class="job-badge"><?php echo htmlspecialchars($job['category']); ?></span>
                        </div>
                        
                        <div class="job-details">
                            <div class="job-detail">
                                <i>📍</i>
                                <span><?php echo htmlspecialchars($job['location'] ?? 'Remote'); ?></span>
                            </div>
                            <div class="job-detail">
                                <i>💰</i>
                                <span><?php echo htmlspecialchars($job['salary'] ?? 'Competitive'); ?></span>
                            </div>
                            <div class="job-detail">
                                <i>⏰</i>
                                <span>Deadline: <?php echo format_date($job['deadline']); ?></span>
                            </div>
                        </div>
                        
                        <div class="job-description">
                            <?php echo nl2br(htmlspecialchars(substr($job['description'], 0, 150))); ?>
                            <?php if (strlen($job['description']) > 150): ?>...<?php endif; ?>
                        </div>
                        
                        <div class="job-actions">
                            <a href="job_apply.php?id=<?php echo $job['id']; ?>" class="btn btn-primary btn-sm">Apply Now</a>
                            <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn btn-secondary btn-sm">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Auto-submit form when filters change
        document.addEventListener('DOMContentLoaded', function() {
            const filters = document.querySelectorAll('select[name="category"], select[name="location"], select[name="company"]');
            filters.forEach(filter => {
                filter.addEventListener('change', function() {
                    this.form.submit();
                });
            });
        });
    </script>
</body>
</html>