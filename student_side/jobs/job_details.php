<?php
session_start();

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    header('Location: ../UHab/student/base.php');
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
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .container {
            max-width: 900px;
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
        .job-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .job-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }
        .company-name {
            color: #667eea;
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .job-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
        .job-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .job-detail {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8fafc;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        .job-detail-icon {
            font-size: 1.5rem;
            margin-right: 15px;
            color: #667eea;
        }
        .job-detail-content h4 {
            margin: 0 0 5px 0;
            color: #2d3748;
            font-weight: 600;
        }
        .job-detail-content p {
            margin: 0;
            color: #718096;
            font-size: 0.9rem;
        }
        .job-description {
            margin-bottom: 30px;
        }
        .job-description h3 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        .job-description p {
            color: #4a5568;
            line-height: 1.8;
            font-size: 1rem;
        }
        .job-requirements {
            margin-bottom: 30px;
        }
        .job-requirements h3 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        .job-requirements p {
            color: #4a5568;
            line-height: 1.8;
            font-size: 1rem;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .deadline-warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
        @media (max-width: 768px) {
            .job-details {
                grid-template-columns: 1fr;
            }
            .action-buttons {
                flex-direction: column;
            }
            .job-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php 
        require_once 'links.php';
        include_job_navigation(''); 
        ?>
        
        <!-- Header -->
        <div class="header">
            <h1>Job Details</h1>
            <p>Detailed information about this position</p>
        </div>

        <!-- Job Card -->
        <div class="job-card">
            <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
            <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
            <span class="job-badge"><?php echo htmlspecialchars($job['category']); ?></span>
            
            <div class="job-details">
                <div class="job-detail">
                    <span class="job-detail-icon">📍</span>
                    <div class="job-detail-content">
                        <h4>Location</h4>
                        <p><?php echo htmlspecialchars($job['location'] ?? 'Remote'); ?></p>
                    </div>
                </div>
                
                <div class="job-detail">
                    <span class="job-detail-icon">💰</span>
                    <div class="job-detail-content">
                        <h4>Salary</h4>
                        <p><?php echo htmlspecialchars($job['salary'] ?? 'Competitive'); ?></p>
                    </div>
                </div>
                
                <div class="job-detail">
                    <span class="job-detail-icon">⏰</span>
                    <div class="job-detail-content">
                        <h4>Application Deadline</h4>
                        <p><?php echo format_date($job['deadline']); ?></p>
                    </div>
                </div>
                
                <div class="job-detail">
                    <span class="job-detail-icon">📅</span>
                    <div class="job-detail-content">
                        <h4>Posted On</h4>
                        <p><?php echo format_date($job['created_at']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="job-description">
                <h3>Job Description</h3>
                <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
            </div>
            
            <?php if (!empty($job['requirements'])): ?>
            <div class="job-requirements">
                <h3>Requirements</h3>
                <p><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p>
            </div>
            <?php endif; ?>
            
            <?php 
            $days_until_deadline = (strtotime($job['deadline']) - time()) / (60 * 60 * 24);
            if ($days_until_deadline <= 7): 
            ?>
            <div class="deadline-warning">
                <strong>⚠️ Deadline Approaching!</strong> This position closes in <?php echo round($days_until_deadline); ?> days.
            </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <a href="job_apply.php?id=<?php echo $job['id']; ?>" class="btn btn-primary">Apply Now</a>
                <a href="jobs.php" class="btn btn-secondary">Back to Jobs</a>
            </div>
        </div>
    </div>
</body>
</html> 