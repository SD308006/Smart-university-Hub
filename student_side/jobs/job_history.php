<?php
session_start();

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    header('Location: index.php');
    exit;
}

// Include database connection
require_once '../../db/db.php';

// Get student ID from session
$student_id = $_SESSION['uId'] ?? null;

// If no student ID in session, redirect to login
if (!$student_id) {
    echo "<script>alert('Please login first!'); window.location.href='../UHab/student/base.php';</script>";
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            border-radius: 10px;
            color: white;
            margin-bottom: 30px;
        }
        .applications-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .application-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
            position: relative;
            overflow: hidden;
        }
        .application-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }
        .application-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--status-color);
        }
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        .job-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
        }
        .company-name {
            color: #718096;
            font-size: 1rem;
            font-weight: 500;
        }
        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: white;
            background: var(--status-color);
        }
        .job-details {
            margin-bottom: 20px;
        }
        .job-detail {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            color: #4a5568;
            font-size: 0.95rem;
        }
        .job-detail-icon {
            margin-right: 10px;
            color: #38a169;
            font-size: 1rem;
        }
        .application-date {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        .status-message {
            background: #f7fafc;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid var(--status-color);
        }
        .status-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }
        .status-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }
        .status-description {
            color: #4a5568;
            line-height: 1.6;
            font-size: 0.95rem;
        }
        .no-applications {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }
        .no-applications h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #4a5568;
        }
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .applications-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .application-card {
                padding: 20px;
            }
            
            .job-title {
                font-size: 1.1rem;
            }
            
            .job-header {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'links.php'; ?>
        <?php include_job_navigation('history'); ?>
        
        <!-- Header -->
        <div class="header">
            <h1>My Applications</h1>
            <p>Track all your job applications and their status</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Applications Grid -->
        <?php if (empty($applications)): ?>
            <div class="no-applications">
                <h3>No applications found</h3>
                <p>You haven't applied to any jobs yet. Start browsing available opportunities!</p>
                <a href="jobs.php" class="btn btn-primary">Browse Jobs</a>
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
                            <div>
                                <div class="job-title"><?php echo htmlspecialchars($app['job_title']); ?></div>
                                <div class="company-name"><?php echo htmlspecialchars($app['company_name']); ?></div>
                            </div>
                            <span class="status-badge"><?php echo strtoupper($app['status']); ?></span>
                        </div>
                        
                        <div class="job-details">
                            <div class="job-detail">
                                <span class="job-detail-icon">🏢</span>
                                <span><?php echo htmlspecialchars($app['category']); ?></span>
                            </div>
                            <div class="job-detail">
                                <span class="job-detail-icon">📍</span>
                                <span><?php echo htmlspecialchars($app['location'] ?? 'Remote'); ?></span>
                            </div>
                            <div class="job-detail">
                                <span class="job-detail-icon">💰</span>
                                <span><?php echo htmlspecialchars($app['salary'] ?? 'Competitive'); ?></span>
                            </div>
                        </div>
                        
                        <div class="application-date">
                            Applied on <?php echo format_date($app['applied_at']); ?>
                        </div>
                        
                        <div class="status-message">
                            <span class="status-icon"><?php echo $status_icon; ?></span>
                            <?php if ($app['status'] === 'Approved'): ?>
                                <div class="status-title">Congratulations!</div>
                                <div class="status-description">
                                    Your application has been approved. The employer will contact you soon with next steps.
                                </div>
                            <?php elseif ($app['status'] === 'Rejected'): ?>
                                <div class="status-title">Application Update</div>
                                <div class="status-description">
                                    Unfortunately, your application was not selected for this position. Keep applying to other opportunities!
                                </div>
                            <?php else: ?>
                                <div class="status-title">Application Pending</div>
                                <div class="status-description">
                                    Your application is currently under review. We'll notify you once there's an update.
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