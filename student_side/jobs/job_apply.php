<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    echo "<script>
        alert('Please login as student first!');
        window.location.href='../student/base.php';
    </script>";
    exit;
}

// Include database connection and common links
require_once '../../db/db.php';
require_once 'links.php';

// Create applications table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        job_id INT NOT NULL,
        availability TEXT,
        cover_letter TEXT,
        status VARCHAR(50) DEFAULT 'Pending',
        applied_at DATETIME NOT NULL,
        resume_path VARCHAR(255) NULL
    )");
    // Debug: Check if table was created
    $stmt = $pdo->query("SHOW TABLES LIKE 'applications'");
    if ($stmt->rowCount() == 0) {
        error_log("Applications table creation failed");
    }
} catch(PDOException $e) {
    error_log("Error creating applications table: " . $e->getMessage());
}

// Create or update notifications table
try {
    // First try to create the table
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        type VARCHAR(50) NOT NULL,
        message TEXT NOT NULL,
        application_id INT,
        job_id INT,
        created_at DATETIME NOT NULL,
        is_read TINYINT(1) DEFAULT 0
    )");

    // Then ensure the 'type' column exists (in case table exists but column doesn't)
    $pdo->exec("ALTER TABLE notifications ADD COLUMN IF NOT EXISTS type VARCHAR(50) NOT NULL DEFAULT 'general'");
    $pdo->exec("ALTER TABLE notifications ADD COLUMN IF NOT EXISTS message TEXT NOT NULL DEFAULT ''");
    $pdo->exec("ALTER TABLE notifications ADD COLUMN IF NOT EXISTS application_id INT NULL");
    $pdo->exec("ALTER TABLE notifications ADD COLUMN IF NOT EXISTS job_id INT NULL");
    $pdo->exec("ALTER TABLE notifications ADD COLUMN IF NOT EXISTS created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
    $pdo->exec("ALTER TABLE notifications ADD COLUMN IF NOT EXISTS is_read TINYINT(1) DEFAULT 0");

} catch(PDOException $e) {
    error_log("Error with notifications table: " . $e->getMessage());
}

// Add updated_at column to applications table if it doesn't exist
try {
    $pdo->exec("ALTER TABLE applications ADD COLUMN IF NOT EXISTS updated_at DATETIME NULL");
} catch(PDOException $e) {
    // Column might already exist, continue
}

// Get student ID from session
$student_id = $_SESSION['uId'] ?? null;

// If no student ID in session, redirect to login
if (!$student_id) {
    echo "<script>alert('Please login first!'); window.location.href='../student/base.php';</script>";
    exit;
}
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$job_id) {
    echo "<script>alert('Invalid job ID!'); window.location.href='jobs.php';</script>";
    exit;
}

// Fetch job details
try {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->execute([$job_id]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$job) {
        header('Location: jobs.php?error=notfound');
        exit;
    }
    
    // Check deadline separately to show a warning if passed, but still allow viewing
    $deadline_passed = strtotime($job['deadline']) < time();
} catch(PDOException $e) {
    error_log("Error fetching job details: " . $e->getMessage());
    header('Location: jobs.php?error=dberror');
    exit;
}

// Check if already applied
try {
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE student_id = ? AND job_id = ?");
    $stmt->execute([$student_id, $job_id]);
    $existing_application = $stmt->fetch();
} catch(PDOException $e) {
    $existing_application = null;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($existing_application) {
        $error_message = "You have already applied for this job!";
    } else {
        $availability = sanitize_input($_POST['availability']);
        $cover_letter = sanitize_input($_POST['cover_letter']);
        
        if (empty($availability) || empty($cover_letter)) {
            $error_message = "Please fill in all required fields!";
        } elseif (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            $error_message = "Please upload your resume as a PDF!";
        } else {
            // Handle resume upload
            $file = $_FILES['resume'];
            if ($file['type'] !== 'application/pdf') {
                $error_message = "Resume must be a PDF file!";
            } else {
                $upload_dir = '../../uploads/resumes/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $filename = time() . '_' . basename($file['name']);
                $resume_path = $upload_dir . $filename;
                if (!move_uploaded_file($file['tmp_name'], $resume_path)) {
                    $error_message = "Error uploading resume!";
                } else {
                    try {
                        $pdo->beginTransaction();

                        // Insert application - store only the filename, not the full path
                        $stmt = $pdo->prepare("INSERT INTO applications (student_id, job_id, availability, cover_letter, status, applied_at, resume_path) VALUES (?, ?, ?, ?, 'Pending', NOW(), ?)");
                        $stmt->execute([$student_id, $job_id, $availability, $cover_letter, $filename]);
                        
                        // Get the application ID
                        $application_id = $pdo->lastInsertId();
                        
                        // Create notification for the new application
                        $notification_text = "You have applied for the position of " . htmlspecialchars($job['title']) . " at " . htmlspecialchars($job['company_name']);
                        $stmt = $pdo->prepare("INSERT INTO notifications (student_id, type, message, application_id, job_id, created_at, is_read) VALUES (?, 'application', ?, ?, ?, NOW(), 0)");
                        $stmt->execute([$student_id, $notification_text, $application_id, $job_id]);
                        
                        $pdo->commit();
                        $success_message = "Application submitted successfully!";
                    } catch(PDOException $e) {
                        $pdo->rollBack();
                        $error_message = "Error submitting application: " . $e->getMessage();
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job - UniVerse</title>
    <link rel="stylesheet" href="saas-design-system.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Job Apply Page Styles - SaaS Design */
        .apply-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .job-summary-card {
            background: linear-gradient(135deg, var(--color-white) 0%, var(--color-gray-50) 100%);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-xl);
            padding: var(--space-8);
            margin-bottom: var(--space-8);
            box-shadow: var(--shadow-base);
            position: relative;
        }
        
        .job-summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
        }
        
        .job-summary-header {
            margin-bottom: var(--space-5);
        }
        
        .job-title {
            font-size: var(--font-size-2xl);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-1);
        }
        
        .company-name {
            color: var(--color-primary);
            font-weight: var(--font-weight-medium);
            font-size: var(--font-size-lg);
            margin-bottom: var(--space-4);
        }
        
        .job-meta-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: var(--space-3);
            margin-bottom: var(--space-4);
        }
        
        .job-meta-item {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            font-size: var(--font-size-sm);
            color: var(--color-gray-600);
        }
        
        .job-meta-icon {
            font-size: var(--font-size-base);
        }
        
        .job-description-preview {
            color: var(--color-gray-700);
            font-size: var(--font-size-sm);
            line-height: var(--line-height-relaxed);
            padding: var(--space-4);
            background: var(--color-gray-50);
            border-radius: var(--radius-md);
            border-left: 3px solid var(--color-primary);
        }
        
        .application-form-card {
            background: var(--color-white);
            border: 1px solid var(--color-gray-200);
            border-radius: var(--radius-xl);
            padding: var(--space-8);
            box-shadow: var(--shadow-base);
        }
        
        .form-header {
            margin-bottom: var(--space-6);
        }
        
        .form-header h2 {
            font-size: var(--font-size-2xl);
            font-weight: var(--font-weight-semibold);
            color: var(--color-gray-900);
            margin-bottom: var(--space-2);
        }
        
        .form-header p {
            color: var(--color-gray-600);
            font-size: var(--font-size-sm);
        }
        
        .form-actions {
            display: flex;
            gap: var(--space-3);
            margin-top: var(--space-6);
        }
        
        @media (max-width: 768px) {
            .job-meta-list {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<?php require('../student/header.php'); ?>
    <?php include_job_navigation('browse'); ?>
    
    <!-- Page Header -->
    <div class="saas-page-header">
        <div class="saas-container">
            <div class="saas-page-header-content">
                <div class="saas-page-header-text">
                    <h1 class="saas-page-header-title">Apply for Job</h1>
                    <p class="saas-page-header-subtitle">Submit your application and take the next step in your career</p>
                </div>
            </div>
        </div>
    </div>

    <div class="saas-container">
        <div class="apply-container">

            <?php if (isset($deadline_passed) && $deadline_passed): ?>
                <div class="saas-alert saas-alert-warning">
                    <strong>⚠️ Deadline Passed:</strong> The deadline for this job has passed. You may still be able to apply, but the employer may not consider late applications.
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="saas-alert saas-alert-error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <?php if (isset($success_message)): ?>
                <div class="saas-alert saas-alert-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <?php if (!isset($job) || empty($job)): ?>
                <div class="saas-alert saas-alert-error">
                    <strong>Error:</strong> Job details could not be loaded. Please try again or return to <a href="jobs.php">Browse Jobs</a>.
                </div>
            <?php else: ?>
            <!-- Job Summary -->
            <div class="job-summary-card">
                <div class="job-summary-header">
                    <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                    <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
                </div>
                
                <div class="job-meta-list">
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
                        <span>Deadline: <?php echo format_date($job['deadline'] ?? date('Y-m-d')); ?></span>
                    </div>
                    <div class="job-meta-item">
                        <span class="job-meta-icon">🏷️</span>
                        <span><?php echo htmlspecialchars($job['category']); ?></span>
                    </div>
                </div>
                
                <div class="job-description-preview">
                    <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                </div>
            </div>

            <?php if ($existing_application): ?>
                <div class="saas-alert saas-alert-warning">
                    <strong>Already Applied!</strong> You have already submitted an application for this position. 
                    Current status: <strong><?php echo $existing_application['status']; ?></strong>
                </div>
                <div style="text-align: center; margin-top: var(--space-6);">
                    <a href="jobs.php" class="saas-btn saas-btn-secondary saas-btn-lg">Back to Jobs</a>
                </div>
            <?php else: ?>
                <!-- Application Form -->
                <div class="application-form-card">
                    <div class="form-header">
                        <h2>Application Form</h2>
                        <p>Fill in the details below to submit your application</p>
                    </div>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="saas-form-group">
                            <label for="availability" class="saas-form-label saas-form-label-required">Availability</label>
                            <select id="availability" name="availability" class="saas-form-select" required>
                                <option value="">Select your availability</option>
                                <option value="Immediately">Immediately</option>
                                <option value="Within 1 week">Within 1 week</option>
                                <option value="Within 2 weeks">Within 2 weeks</option>
                                <option value="Within 1 month">Within 1 month</option>
                                <option value="Flexible">Flexible</option>
                            </select>
                        </div>
                        
                        <div class="saas-form-group">
                            <label for="cover_letter" class="saas-form-label saas-form-label-required">Cover Letter</label>
                            <textarea id="cover_letter" 
                                      name="cover_letter" 
                                      class="saas-form-textarea" 
                                      placeholder="Explain why you're interested in this position and why you'd be a great fit..." 
                                      required></textarea>
                            <span class="saas-form-hint">
                                Tell us about your relevant experience, skills, and motivation for applying.
                            </span>
                        </div>
                        
                        <div class="saas-form-group">
                            <label for="resume" class="saas-form-label saas-form-label-required">Resume (PDF)</label>
                            <input type="file" 
                                   id="resume" 
                                   name="resume" 
                                   class="saas-form-input" 
                                   accept=".pdf" 
                                   required>
                            <span class="saas-form-hint">
                                Upload your resume as a PDF file (max 10MB).
                            </span>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="saas-btn saas-btn-primary saas-btn-lg">Submit Application</button>
                            <a href="jobs.php" class="saas-btn saas-btn-secondary saas-btn-lg">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php endif; // End if existing_application ?>
            <?php endif; // End if job exists ?>
        </div>
    </div>
</body>
</html>