<?php
session_start();

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    header('Location: ../student/base.php');
    exit;
}
// Include database connection
require_once '../../db/db.php';

// Get student ID from session
$student_id = $_SESSION['uId'] ?? null;

// If no student ID in session, redirect to login
if (!$student_id) {
    echo "<script>alert('Please login first!'); window.location.href='../student/base.php';</script>";
    exit;
}

// Fetch student's applications with job details
try {
    $stmt = $pdo->prepare("
        SELECT a.*, j.title as job_title, j.company_name, j.category, j.location, j.salary, j.deadline
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        WHERE a.student_id = ?
        ORDER BY a.applied_at DESC
    ");
    $stmt->execute([$student_id]);
    $applications = $stmt->fetchAll();
} catch(PDOException $e) {
    $error_message = "Error fetching applications: " . $e->getMessage();
    $applications = [];
}

// Helper function to format date (overrides the one from db.php for this page)
// function format_date($date) {
//     return date('M d, Y g:i A', strtotime($date));
// }

// Helper function to get status color
function get_status_color($status) {
    switch ($status) {
        case 'Approved':
            return '#38a169';
        case 'Rejected':
            return '#e53e3e';
        case 'Pending':
            return '#d69e2e';
        default:
            return '#718096';
    }
}

// Helper function to get status icon
function get_status_icon($status) {
    switch ($status) {
        case 'Approved':
            return '🎉';
        case 'Rejected':
            return '❌';
        case 'Pending':
            return '⏳';
        default:
            return '📋';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - UniVerse</title>
    <link rel="stylesheet" href="saas-design-system.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Application History Page Styles - SaaS Design */
        .applications-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }
        
        .application-card {
            background: var(--color-white);
            border-radius: var(--radius-xl);
            padding: var(--space-6);
            border: 1px solid var(--color-gray-200);
            box-shadow: var(--shadow-base);
            transition: all var(--transition-base);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: var(--space-4);
        }
        
        .application-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .application-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--status-color);
            box-shadow: 0 0 10px var(--status-color);
        }
        
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: var(--space-3);
        }
        
        .job-info {
            flex: 1;
        }
        
        .job-title {
            font-size: var(--font-size-lg);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-1);
        }
        
        .company-name {
            color: var(--color-gray-600);
            font-size: var(--font-size-sm);
            font-weight: var(--font-weight-medium);
        }
        
        .status-badge {
            padding: var(--space-1) var(--space-3);
            border-radius: var(--radius-full);
            font-size: var(--font-size-xs);
            font-weight: var(--font-weight-semibold);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: white;
            background: var(--status-color);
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
            color: var(--color-gray-600);
            font-size: var(--font-size-sm);
        }
        
        .job-meta-icon {
            width: 16px;
            text-align: center;
        }
        
        .application-date {
            color: var(--color-gray-500);
            font-size: var(--font-size-xs);
            padding: var(--space-2) var(--space-3);
            background: var(--color-gray-50);
            border-radius: var(--radius-md);
        }
        
        .status-message {
            background: var(--color-gray-50);
            border-radius: var(--radius-md);
            padding: var(--space-4);
            border-left: 3px solid var(--status-color);
        }
        
        .status-message-header {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            margin-bottom: var(--space-2);
        }
        
        .status-icon {
            font-size: var(--font-size-xl);
        }
        
        .status-title {
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
        }
        
        .status-description {
            color: var(--color-gray-600);
            line-height: var(--line-height-relaxed);
            font-size: var(--font-size-sm);
        }
        
        /* Empty State */
        .no-applications {
            text-align: center;
            padding: var(--space-16) var(--space-6);
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-lg);
        }
        
        .no-applications h3 {
            font-size: var(--font-size-2xl);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-2);
        }
        
        .no-applications p {
            color: var(--color-gray-600);
            margin-bottom: var(--space-6);
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .applications-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .application-card {
                padding: var(--space-5);
            }
            
            .job-header {
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="../student/style.css">
</head>
<body>
<?php require('../student/header.php'); ?>
    <?php include 'links.php'; ?>
    <?php include_job_navigation('history'); ?>
    
    <!-- Page Header -->
    <div class="saas-page-header">
        <div class="saas-container">
            <div class="saas-page-header-content">
                <div class="saas-page-header-text">
                    <h1 class="saas-page-header-title">My Applications</h1>
                    <p class="saas-page-header-subtitle">Track the status and progress of all your job applications</p>
                </div>
            </div>
        </div>
    </div>

    <div class="saas-container">
        <?php if (isset($error_message)): ?>
            <div class="saas-alert saas-alert-error">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Applications Grid -->
        <?php if (empty($applications)): ?>
            <div class="no-applications">
                <h3>No applications yet</h3>
                <p>You haven't applied to any jobs yet. Start exploring opportunities and submit your first application!</p>
                <a href="jobs.php" class="saas-btn saas-btn-primary">Browse Jobs</a>
            </div>
        <?php else: ?>
            <div class="applications-grid">
                <?php foreach ($applications as $app): ?>
                    <?php 
                    $status_color = get_status_color($app['status']);
                    $status_icon = get_status_icon($app['status']);
                    ?>
                    <div class="application-card" style="--status-color: <?php echo $status_color; ?>">
                        <div class="job-header">
                            <div class="job-info">
                                <div class="job-title"><?php echo htmlspecialchars($app['job_title']); ?></div>
                                <div class="company-name"><?php echo htmlspecialchars($app['company_name']); ?></div>
                            </div>
                            <span class="status-badge"><?php echo strtoupper($app['status']); ?></span>
                        </div>
                        
                        <div class="job-meta">
                            <div class="job-meta-item">
                                <span class="job-meta-icon">🏢</span>
                                <span><?php echo htmlspecialchars($app['category']); ?></span>
                            </div>
                            <div class="job-meta-item">
                                <span class="job-meta-icon">📍</span>
                                <span><?php echo htmlspecialchars($app['location'] ?? 'Remote'); ?></span>
                            </div>
                            <div class="job-meta-item">
                                <span class="job-meta-icon">💰</span>
                                <span><?php echo htmlspecialchars($app['salary'] ?? 'Competitive'); ?></span>
                            </div>
                        </div>
                        
                        <div class="application-date">
                            Applied on <?php echo format_date($app['applied_at']); ?>
                        </div>
                        
                        <div class="status-message">
                            <div class="status-message-header">
                                <span class="status-icon"><?php echo $status_icon; ?></span>
                                <?php if ($app['status'] === 'Approved'): ?>
                                    <div class="status-title">Congratulations!</div>
                                <?php elseif ($app['status'] === 'Rejected'): ?>
                                    <div class="status-title">Application Update</div>
                                <?php else: ?>
                                    <div class="status-title">Under Review</div>
                                <?php endif; ?>
                            </div>
                            <?php if ($app['status'] === 'Approved'): ?>
                                <div class="status-description">
                                    Your application has been approved. The employer will contact you soon with next steps.
                                </div>
                            <?php elseif ($app['status'] === 'Rejected'): ?>
                                <div class="status-description">
                                    Unfortunately, your application was not selected. Keep applying to other opportunities!
                                </div>
                            <?php else: ?>
                                <div class="status-description">
                                    Your application is being reviewed. We'll notify you once there's an update.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html> 