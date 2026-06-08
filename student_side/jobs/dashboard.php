<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: ../student/base.php');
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
    <link rel="stylesheet" href="saas-design-system.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Dashboard-specific styles using SaaS design system */
        
        /* World-Wide Jobs Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(4px);
            padding: var(--space-6);
        }

        .modal-content {
            background: var(--color-white);
            margin: 5% auto;
            padding: 0;
            border-radius: var(--radius-xl);
            width: 90%;
            max-width: 900px;
            position: relative;
            box-shadow: var(--shadow-xl);
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: var(--space-6);
            border-bottom: 1px solid var(--color-gray-200);
        }
        
        .modal-header h2 {
            font-size: var(--font-size-2xl);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin: 0;
        }
        
        .modal-body {
            padding: var(--space-6);
        }

        .platform-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--space-4);
        }

        .platform-card {
            background: var(--color-white);
            padding: var(--space-6);
            border-radius: var(--radius-lg);
            text-decoration: none;
            color: var(--color-gray-900);
            text-align: center;
            border: 1px solid var(--color-gray-200);
            transition: all var(--transition-base);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--space-3);
        }

        .platform-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--color-primary);
        }

        .platform-icon {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--font-size-3xl);
            background: var(--color-primary-light);
            border-radius: var(--radius-lg);
        }
        
        .platform-name {
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-medium);
            color: var(--color-gray-700);
        }

        .close-modal {
            margin-top: var(--space-4);
        }
        
        /* Feature/Action Cards - Enhanced */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }
        
        .feature-card {
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-xl);
            padding: var(--space-8);
            box-shadow: var(--shadow-base);
            transition: all var(--transition-base);
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: var(--space-4);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity var(--transition-base);
        }
        
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-primary-lg);
            border-color: var(--color-primary);
        }
        
        .feature-card:hover::before {
            opacity: 1;
        }
        
        .feature-title {
            font-size: var(--font-size-xl);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin: 0;
            letter-spacing: -0.01em;
        }
        
        .feature-description {
            font-size: var(--font-size-sm);
            color: var(--color-gray-600);
            line-height: var(--line-height-relaxed);
            margin: 0;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: var(--space-6);
            margin-bottom: var(--space-8);
        }

    </style>
    <link rel="stylesheet" href="../student/style.css">
</head>
<body>
<?php require('../student/header.php'); ?>
    <?php include_job_navigation('dashboard'); ?>
    
    <!-- Page Header -->
    <div class="saas-page-header">
        <div class="saas-container">
            <div class="saas-page-header-content">
                <div class="saas-page-header-text" style="text-align: center;">
                    <h1 class="saas-h1" style="font-size: 3rem; margin-bottom: var(--space-3);">Student Job Dashboard</h1>
                    <p class="saas-page-header-subtitle">Track your applications, discover opportunities, and manage your career journey</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="saas-container">
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="saas-stat-card">
                <div class="saas-stat-icon saas-icon-badge-success">💼</div>
                <div class="saas-stat-label">Available Jobs</div>
                <div class="saas-stat-value"><?php echo $available_jobs; ?></div>
                <div class="saas-stat-trend positive">
                    <span>↑</span>
                    <span>Active positions</span>
                </div>
            </div>
            
            <div class="saas-stat-card">
                <div class="saas-stat-icon saas-icon-badge-info">📊</div>
                <div class="saas-stat-label">Total Applications</div>
                <div class="saas-stat-value"><?php echo $total_applications; ?></div>
                <div class="saas-stat-trend">
                    <span>📄</span>
                    <span>Submitted</span>
                </div>
            </div>
            
            <div class="saas-stat-card">
                <div class="saas-stat-icon saas-icon-badge-warning">⏳</div>
                <div class="saas-stat-label">Pending Review</div>
                <div class="saas-stat-value"><?php echo $pending_applications; ?></div>
                <div class="saas-stat-trend">
                    <span>⏱️</span>
                    <span>Under review</span>
                </div>
            </div>
            
            <div class="saas-stat-card">
                <div class="saas-stat-icon saas-icon-badge-purple">✨</div>
                <div class="saas-stat-label">Approved</div>
                <div class="saas-stat-value"><?php echo $approved_applications; ?></div>
                <div class="saas-stat-trend positive">
                    <span>✓</span>
                    <span>Success rate</span>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="feature-grid">
            <a href="jobs.php" class="feature-card">
                <div class="feature-icon saas-icon-badge-success saas-icon-badge-lg">🔍</div>
                <div>
                    <h3 class="feature-title">Browse Jobs</h3>
                    <p class="feature-description">Explore all available jobs and find your perfect match</p>
                </div>
            </a>
            
            <a href="jobs.php" class="feature-card">
                <div class="feature-icon saas-icon-badge-info saas-icon-badge-lg">📝</div>
                <div>
                    <h3 class="feature-title">Apply for Jobs</h3>
                    <p class="feature-description">Submit new job applications quickly and easily</p>
                </div>
            </a>
            
            <a href="job_history.php" class="feature-card">
                <div class="feature-icon saas-icon-badge-purple saas-icon-badge-lg">📋</div>
                <div>
                    <h3 class="feature-title">My Applications</h3>
                    <p class="feature-description">Track status and updates on all your applications</p>
                </div>
            </a>
            
            <a href="#" class="feature-card" onclick="showWorldWideJobs(); return false;">
                <div class="feature-icon saas-icon-badge-warning saas-icon-badge-lg">🌍</div>
                <div>
                    <h3 class="feature-title">Global Job Platforms</h3>
                    <p class="feature-description">Access worldwide opportunities on popular platforms</p>
                </div>
            </a>
        </div>
    </div>

    
    <!-- World-Wide Job Platforms Modal -->
    <div id="worldWideJobsModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Global Job Platforms</h2>
            </div>
            <div class="modal-body">
                <div class="platform-grid">
                    <a href="https://www.linkedin.com/jobs/" target="_blank" class="platform-card">
                        <div class="platform-icon">💼</div>
                        <span class="platform-name">LinkedIn Jobs</span>
                    </a>
                    <a href="https://www.fiverr.com/" target="_blank" class="platform-card">
                        <div class="platform-icon">🎨</div>
                        <span class="platform-name">Fiverr</span>
                    </a>
                    <a href="https://remotive.com/" target="_blank" class="platform-card">
                        <div class="platform-icon">🏠</div>
                        <span class="platform-name">Remotive</span>
                    </a>
                    <a href="https://www.upwork.com/" target="_blank" class="platform-card">
                        <div class="platform-icon">💻</div>
                        <span class="platform-name">Upwork</span>
                    </a>
                    <a href="https://www.freelancer.com/" target="_blank" class="platform-card">
                        <div class="platform-icon">⚡</div>
                        <span class="platform-name">Freelancer</span>
                    </a>
                    <a href="https://www.glassdoor.com/" target="_blank" class="platform-card">
                        <div class="platform-icon">🔍</div>
                        <span class="platform-name">Glassdoor</span>
                    </a>
                </div>
                <div style="text-align: center;">
                    <button onclick="closeWorldWideJobs()" class="saas-btn saas-btn-secondary close-modal">Close</button>
                </div>
            </div>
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