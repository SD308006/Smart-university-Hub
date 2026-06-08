<?php
session_start();

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    header('Location: ../student/base.php');
    exit;
}

// Include database connection and common links
require_once '../../db/db.php';
require_once 'links.php';

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$job_id) {
    echo "<script>alert('Invalid job ID!'); window.location.href='jobs.php';</script>";
    exit;
}

// Fetch job details
try {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ? AND deadline >= CURDATE()");
    $stmt->execute([$job_id]);
    $job = $stmt->fetch();
    
    if (!$job) {
        echo "<script>alert('Job not found or deadline has passed!'); window.location.href='jobs.php';</script>";
        exit;
    }
} catch(PDOException $e) {
    echo "<script>alert('Error fetching job details!'); window.location.href='jobs.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details - UniVerse</title>
    <link rel="stylesheet" href="saas-design-system.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Job Details Page Styles - SaaS Design */
        .job-details-container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .job-details-card {
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-xl);
            padding: var(--space-8);
            box-shadow: var(--shadow-base);
            margin-bottom: var(--space-8);
            position: relative;
        }
        
        .job-details-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
        }
        
        .job-details-header {
            margin-bottom: var(--space-6);
        }
        
        .job-title {
            font-size: var(--font-size-3xl);
            font-weight: var(--font-weight-bold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-2);
            letter-spacing: -0.02em;
        }
        
        .company-name {
            color: var(--color-primary);
            font-weight: var(--font-weight-semibold);
            font-size: var(--font-size-lg);
            margin-bottom: var(--space-4);
        }
        
        .job-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-4);
            margin-bottom: var(--space-6);
        }
        
        .job-meta-item {
            display: flex;
            align-items: flex-start;
            padding: var(--space-4);
            background: var(--color-gray-50);
            border-radius: var(--radius-md);
            border-left: 3px solid var(--color-primary);
        }
        
        .job-meta-icon {
            font-size: var(--font-size-xl);
            margin-right: var(--space-3);
        }
        
        .job-meta-content h4 {
            margin: 0 0 var(--space-1) 0;
            color: var(--color-gray-900);
            font-weight: var(--font-weight-semibold);
            font-size: var(--font-size-sm);
        }
        
        .job-meta-content p {
            margin: 0;
            color: var(--color-gray-600);
            font-size: var(--font-size-sm);
        }
        
        .job-section {
            margin-bottom: var(--space-6);
        }
        
        .job-section h3 {
            color: var(--color-gray-900);
            margin-bottom: var(--space-3);
            font-size: var(--font-size-xl);
            font-weight: var(--font-weight-semibold);
        }
        
        .job-section-content {
            color: var(--color-gray-700);
            line-height: var(--line-height-relaxed);
            font-size: var(--font-size-base);
        }
        
        .action-buttons {
            display: flex;
            gap: var(--space-3);
            margin-top: var(--space-8);
        }
        
        @media (max-width: 768px) {
            .job-meta-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .job-title {
                font-size: var(--font-size-2xl);
            }
        }
    </style>
    <link rel="stylesheet" href="../student/style.css">
</head>
<body>
<?php require('../student/header.php'); ?>
    <?php
    require_once 'links.php';
    include_job_navigation('');
    ?>
    
    <!-- Page Header -->
    <div class="saas-page-header">
        <div class="saas-container">
            <div class="saas-page-header-content">
                <div class="saas-page-header-text">
                    <h1 class="saas-page-header-title">Job Details</h1>
                    <p class="saas-page-header-subtitle">Review all information about this opportunity</p>
                </div>
            </div>
        </div>
    </div>

    <div class="saas-container">
        <div class="job-details-container">

            <!-- Job Card -->
            <div class="job-details-card">
                <div class="job-details-header">
                    <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                    <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
                    <span class="saas-badge saas-badge-primary"><?php echo htmlspecialchars($job['category']); ?></span>
                </div>
                
                <?php 
                $days_until_deadline = (strtotime($job['deadline']) - time()) / (60 * 60 * 24);
                if ($days_until_deadline <= 7): 
                ?>
                <div class="saas-alert saas-alert-warning">
                    <strong>⚠️ Deadline Approaching!</strong> This position closes in <?php echo round($days_until_deadline); ?> days.
                </div>
                <?php endif; ?>
                
                <div class="job-meta-grid">
                    <div class="job-meta-item">
                        <span class="job-meta-icon">📍</span>
                        <div class="job-meta-content">
                            <h4>Location</h4>
                            <p><?php echo htmlspecialchars($job['location'] ?? 'Remote'); ?></p>
                        </div>
                    </div>
                    
                    <div class="job-meta-item">
                        <span class="job-meta-icon">💰</span>
                        <div class="job-meta-content">
                            <h4>Salary</h4>
                            <p><?php echo htmlspecialchars($job['salary'] ?? 'Competitive'); ?></p>
                        </div>
                    </div>
                    
                    <div class="job-meta-item">
                        <span class="job-meta-icon">⏰</span>
                        <div class="job-meta-content">
                            <h4>Deadline</h4>
                            <p><?php echo format_date($job['deadline']); ?></p>
                        </div>
                    </div>
                    
                    <div class="job-meta-item">
                        <span class="job-meta-icon">📅</span>
                        <div class="job-meta-content">
                            <h4>Posted On</h4>
                            <p><?php echo format_date($job['created_at']); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="job-section">
                    <h3>Job Description</h3>
                    <div class="job-section-content">
                        <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                    </div>
                </div>
                
                <?php if (!empty($job['requirements'])): ?>
                <div class="job-section">
                    <h3>Requirements</h3>
                    <div class="job-section-content">
                        <?php echo nl2br(htmlspecialchars($job['requirements'])); ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="action-buttons">
                    <a href="job_apply.php?id=<?php echo $job['id']; ?>" class="saas-btn saas-btn-primary saas-btn-lg">Apply Now</a>
                    <a href="jobs.php" class="saas-btn saas-btn-secondary saas-btn-lg">Back to Jobs</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 