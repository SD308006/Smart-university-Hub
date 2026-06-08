<?php
session_start();

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    header('Location: ../student/base.php');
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
    <link rel="stylesheet" href="saas-design-system.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Browse Jobs Page Styles - SaaS Design */
        .search-filter-card {
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-xl);
            padding: var(--space-8);
            margin-bottom: var(--space-8);
            box-shadow: var(--shadow-base);
            background: linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(249, 250, 252, 1) 100%);
        }
        
        .filter-title {
            font-size: var(--font-size-xl);
            font-weight: var(--font-weight-bold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-5);
            letter-spacing: -0.015em;
        }
        
        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-4);
        }
        
        /* Job Cards Grid */
        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }
        
        .job-card {
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-xl);
            padding: var(--space-6);
            box-shadow: var(--shadow-base);
            transition: all var(--transition-base);
            display: flex;
            flex-direction: column;
            gap: var(--space-4);
            position: relative;
            overflow: hidden;
        }
        
        .job-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity var(--transition-base);
        }
        
        .job-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-primary-lg);
            border-color: var(--color-primary);
        }
        
        .job-card:hover::before {
            opacity: 1;
        }
        
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: var(--space-3);
        }
        
        .job-title {
            font-size: var(--font-size-lg);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-1);
        }
        
        .company-name {
            color: var(--color-primary);
            font-weight: var(--font-weight-medium);
            font-size: var(--font-size-sm);
        }
        
        .job-meta {
            display: flex;
            flex-direction: column;
            gap: var(--space-2);
        }
        
        .job-meta-item {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            font-size: var(--font-size-sm);
            color: var(--color-gray-600);
        }
        
        .job-meta-icon {
            width: 16px;
            text-align: center;
        }
        
        .job-description {
            color: var(--color-gray-600);
            font-size: var(--font-size-sm);
            line-height: var(--line-height-relaxed);
        }
        
        .job-actions {
            display: flex;
            gap: var(--space-3);
            margin-top: auto;
        }
        
        /* Empty State */
        .no-jobs {
            text-align: center;
            padding: var(--space-16) var(--space-6);
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-lg);
        }
        
        .no-jobs h3 {
            font-size: var(--font-size-2xl);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-2);
        }
        
        .no-jobs p {
            color: var(--color-gray-600);
            margin-bottom: var(--space-6);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .jobs-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-row {
                grid-template-columns: 1fr;
            }
            
            .job-header {
                flex-direction: column;
            }
            
            .job-actions {
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="../student/style.css">
</head>
<body>
<?php require('../student/header.php'); ?>
    <?php include 'links.php'; ?>
    <?php include_job_navigation('browse'); ?>

    <!-- Page Header -->
    <div class="saas-page-header">
        <div class="saas-container">
            <div class="saas-page-header-content">
                <div class="saas-page-header-text">
                    <h1 class="saas-page-header-title">Browse Jobs</h1>
                    <p class="saas-page-header-subtitle">Discover exciting career opportunities and find your perfect match</p>
                </div>
            </div>
        </div>
    </div>

    <div class="saas-container">
        <!-- Search and Filter -->
        <div class="search-filter-card">
            <h2 class="filter-title">Filter Jobs</h2>
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="saas-form-group">
                        <label for="search" class="saas-form-label">Search</label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               class="saas-form-input" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search by title, company...">
                    </div>
                    
                    <div class="saas-form-group">
                        <label for="category" class="saas-form-label">Category</label>
                        <select id="category" name="category" class="saas-form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                        <?php echo ($category_filter == $cat['category']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="saas-form-group">
                        <label for="location" class="saas-form-label">Location</label>
                        <select id="location" name="location" class="saas-form-select">
                            <option value="">All Locations</option>
                            <?php foreach ($locations as $loc): ?>
                                <option value="<?php echo htmlspecialchars($loc['location']); ?>" 
                                        <?php echo ($location_filter == $loc['location']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($loc['location']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="saas-form-group">
                        <label for="company" class="saas-form-label">Company</label>
                        <select id="company" name="company" class="saas-form-select">
                            <option value="">All Companies</option>
                            <?php foreach ($companies as $comp): ?>
                                <option value="<?php echo htmlspecialchars($comp['company_name']); ?>" 
                                        <?php echo ($company_filter == $comp['company_name']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($comp['company_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="saas-form-group">
                        <label class="saas-form-label">&nbsp;</label>
                        <button type="submit" class="saas-btn saas-btn-primary" style="width: 100%;">Apply Filters</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="saas-alert saas-alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Jobs Grid -->
        <?php if (empty($jobs)): ?>
            <div class="no-jobs">
                <h3>No jobs found</h3>
                <p>Try adjusting your search criteria or check back later for new opportunities.</p>
                <a href="jobs.php" class="saas-btn saas-btn-primary">Clear Filters</a>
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
                            <span class="saas-badge saas-badge-primary"><?php echo htmlspecialchars($job['category']); ?></span>
                        </div>
                        
                        <div class="job-meta">
                            <div class="job-meta-item">
                                <span class="job-meta-icon">📍</span>
                                <span><?php echo htmlspecialchars($job['location'] ?? 'Remote'); ?></span>
                            </div>
                            <div class="job-meta-item">
                                <span class="job-meta-icon">💰</span>
                                <span><?php echo htmlspecialchars($job['salary'] ?? 'Competitive'); ?></span>
                            </div>
                            <div class="job-meta-item">
                                <span class="job-meta-icon">⏰</span>
                                <span>Deadline: <?php echo format_date($job['deadline']); ?></span>
                            </div>
                        </div>
                        
                        <div class="job-description">
                            <?php echo nl2br(htmlspecialchars(substr($job['description'], 0, 150))); ?>
                            <?php if (strlen($job['description']) > 150): ?>...<?php endif; ?>
                        </div>
                        
                        <div class="job-actions">
                            <a href="job_apply.php?id=<?php echo $job['id']; ?>" class="saas-btn saas-btn-primary saas-btn-sm">Apply Now</a>
                            <a href="job_details.php?id=<?php echo $job['id']; ?>" class="saas-btn saas-btn-secondary saas-btn-sm">View Details</a>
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