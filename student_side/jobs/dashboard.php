<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../../UHab/student/base.php');
    exit;
}

// Include database connection and common links
require_once '../../db/db.php';
require_once 'links.php';

// Get statistics
$student_id = $_SESSION['uId']; // Using the correct session variable name

// Get available jobs count
$stmt = $pdo->query("SELECT COUNT(*) FROM jobs WHERE deadline >= CURDATE()");
$available_jobs = $stmt->fetchColumn();

// Get application statistics
$stmt = $pdo->prepare("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved
    FROM applications WHERE student_id = ?");
$stmt->execute([$student_id]);
$stats = $stmt->fetch();

$total_applications = $stats['total'] ?? 0;
$pending_applications = $stats['pending'] ?? 0;
$approved_applications = $stats['approved'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Job Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 80%;
            max-width: 900px;
            position: relative;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .platform-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .platform-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-decoration: none;
            color: inherit;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid #e2e8f0;
        }

        .platform-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
        }

        .platform-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .close-modal {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            display: block;
            margin: 20px auto 0;
            transition: transform 0.3s ease;
        }

        .close-modal:hover {
            transform: translateY(-2px);
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .dashboard-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .dashboard-header p {
            margin: 10px 0 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: block;
        }
        
        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #2d3748;
        }
        
        .feature-description {
            color: #718096;
            line-height: 1.6;
        }
        
        .stats-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .stat-card {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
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
</head>
<body>
    <div class="dashboard-container">
        <?php include_job_navigation('dashboard'); ?>
        <div class="dashboard-header">
            <h1 style="font-size:3rem;">🚀 Student Job Dashboard</h1>
            <p style="font-size:1.3rem;">Track your job journey, applications, and opportunities in one place!</p>
        </div>
        <div class="stats-section" style="margin-bottom:40px;">
            <div class="stats-grid">
                <div class="stat-card" style="background:linear-gradient(135deg,#38a169 0%,#43e97b 100%);">
                    <div class="stat-number" style="font-size:2.5rem;">👔 <?php echo $available_jobs; ?></div>
                    <div class="stat-label">Total Jobs</div>
                </div>
                <div class="stat-card" style="background:linear-gradient(135deg,#3182ce 0%,#6b8dd6 100%);">
                    <div class="stat-number" style="font-size:2.5rem;">📄 <?php echo $total_applications; ?></div>
                    <div class="stat-label">Total Applications</div>
                </div>
                <div class="stat-card" style="background:linear-gradient(135deg,#d69e2e 0%,#f6e05e 100%);">
                    <div class="stat-number" style="font-size:2.5rem;">⏳ <?php echo $pending_applications; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card" style="background:linear-gradient(135deg,#805ad5 0%,#b794f4 100%);">
                    <div class="stat-number" style="font-size:2.5rem;">✅ <?php echo $approved_applications; ?></div>
                    <div class="stat-label">Approved</div>
                </div>
            </div>
        </div>
        <div class="feature-grid" style="margin-bottom:0;">
            <a href="jobs.php" class="feature-card" style="border:2px solid #38a169;">
                <span class="feature-icon">🔍</span>
                <div class="feature-title">Browse Jobs</div>
                <div class="feature-description">Explore all available jobs and find your match.</div>
            </a>
            <a href="jobs.php" class="feature-card" style="border:2px solid #3182ce;">
                <span class="feature-icon">📝</span>
                <div class="feature-title">Apply for Jobs</div>
                <div class="feature-description">Submit new job applications easily.</div>
            </a>
            <a href="job_history.php" class="feature-card notification-badge" style="border:2px solid #805ad5;">
                <span class="feature-icon">📋</span>
                <div class="feature-title">Application History</div>
                <div class="feature-description">See all your job applications and their status.</div>
            </a>
            <a href="#" class="feature-card" onclick="showWorldWideJobs()" style="border:2px solid #d69e2e;">
                <span class="feature-icon">🌍</span>
                <div class="feature-title">World-Wide Job Panel</div>
                <div class="feature-description">Access global job platforms for more opportunities.</div>
            </a>
        </div>
    </div>
    
    <div id="worldWideJobsModal" class="modal" style="display: none;">
        <div class="modal-content">
            <h2>🌍 World-Wide Job Platforms</h2>
            <div class="platform-grid">
                <a href="https://www.linkedin.com/jobs/" target="_blank" class="platform-card">
                    <div class="platform-icon">💼</div>
                    <div>LinkedIn Jobs</div>
                </a>
                <a href="https://www.fiverr.com/" target="_blank" class="platform-card">
                    <div class="platform-icon">🎨</div>
                    <div>Fiverr</div>
                </a>
                <a href="https://remotive.com/" target="_blank" class="platform-card">
                    <div class="platform-icon">🏠</div>
                    <div>Remotive</div>
                </a>
                <a href="https://www.upwork.com/" target="_blank" class="platform-card">
                    <div class="platform-icon">💻</div>
                    <div>Upwork</div>
                </a>
                <a href="https://www.freelancer.com/" target="_blank" class="platform-card">
                    <div class="platform-icon">⚡</div>
                    <div>Freelancer</div>
                </a>
                <a href="https://www.glassdoor.com/" target="_blank" class="platform-card">
                    <div class="platform-icon">🔍</div>
                    <div>Glassdoor</div>
                </a>
            </div>
            <button onclick="closeWorldWideJobs()" class="close-modal">Close</button>
        </div>
    </div>

    <script>
        function showWorldWideJobs() {
            document.getElementById('worldWideJobsModal').style.display = 'block';
        }

        function closeWorldWideJobs() {
            document.getElementById('worldWideJobsModal').style.display = 'none';
        }

        // Close modal if clicking outside of it
        window.onclick = function(event) {
            var modal = document.getElementById('worldWideJobsModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        // Check for notifications
        function checkNotifications() {
            fetch('./job_notifications.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=get_notifications'
            })
            .then(response => response.json())
            .then(notifications => {
                if (notifications.length > 0) {
                    showNotificationPopup(notifications[0]);
                }
            })
            .catch(error => console.error('Error checking notifications:', error));
        }
        
        function showNotificationPopup(notification) {
            const popup = document.createElement('div');
            popup.className = 'notification-popup';
            popup.innerHTML = `
                <div class="notification-content ${notification.status.toLowerCase()}">
                    <div class="notification-header">
                        <h3>${notification.status} Application</h3>
                        <button class="close-btn" onclick="this.parentElement.parentElement.parentElement.remove()">×</button>
                    </div>
                    <div class="notification-body">
                        <p><strong>Job:</strong> ${notification.job_title}</p>
                        <p><strong>Company:</strong> ${notification.company_name}</p>
                        <p><strong>Status:</strong> ${notification.status}</p>
                        <p>${notification.message}</p>
                    </div>
                    <div class="notification-footer">
                        <button onclick="markNotificationRead(${notification.id})">Mark as Read</button>
                    </div>
                </div>
            `;
            document.body.appendChild(popup);
            
            setTimeout(() => {
                if (popup.parentElement) {
                    popup.remove();
                }
            }, 10000);
        }
        
        function markNotificationRead(notificationId) {
            fetch('../job_notifications.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=mark_read&notification_id=${notificationId}`
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    document.querySelector('.notification-popup').remove();
                }
            })
            .catch(error => console.error('Error marking notification as read:', error));
        }
        
        // Check notifications on page load and every 30 seconds
        document.addEventListener('DOMContentLoaded', function() {
            checkNotifications();
            setInterval(checkNotifications, 30000);
        });
    </script>
</body>
</html> 