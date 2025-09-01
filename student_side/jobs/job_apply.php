<?php
session_start();

// Check if student is logged in
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    echo "<script>
        alert('Please login as student first!');
        window.location.href='../UHab/student/base.php';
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
    echo "<script>alert('Please login first!'); window.location.href='../UHab/student/base.php';</script>";
    exit;
}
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
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .container {
            max-width: 800px;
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
        .job-summary {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .job-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .company-name {
            color: #667eea;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .job-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .job-detail {
            display: flex;
            align-items: center;
            color: #666;
        }
        .job-detail i {
            margin-right: 8px;
            color: #667eea;
        }
        .application-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
        }
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 14px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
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
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        require_once 'links.php';
        include_job_navigation('apply');
        ?>
        
        <!-- Header -->
        <div class="header">
            <h1>Apply for Job</h1>
            <p>Submit your application for this position</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <!-- Job Summary -->
        <div class="job-summary">
            <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
            <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
            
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
                <div class="job-detail">
                    <i>🏷️</i>
                    <span><?php echo htmlspecialchars($job['category']); ?></span>
                </div>
            </div>
            
            <div style="color: #666; line-height: 1.6;">
                <?php echo nl2br(htmlspecialchars($job['description'])); ?>
            </div>
        </div>

        <?php if ($existing_application): ?>
            <div class="alert alert-warning">
                <strong>Already Applied!</strong> You have already applied for this position. 
                Current status: <strong><?php echo $existing_application['status']; ?></strong>
            </div>
        <?php else: ?>
            <!-- Application Form -->
            <div class="application-form">
                <h2>Application Form</h2>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="availability" class="form-label">Availability *</label>
                        <select id="availability" name="availability" class="form-control" required>
                            <option value="">Select your availability</option>
                            <option value="Immediately">Immediately</option>
                            <option value="Within 1 week">Within 1 week</option>
                            <option value="Within 2 weeks">Within 2 weeks</option>
                            <option value="Within 1 month">Within 1 month</option>
                            <option value="Flexible">Flexible</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="cover_letter" class="form-label">Cover Letter *</label>
                        <textarea id="cover_letter" name="cover_letter" class="form-control" 
                                  placeholder="Please write a cover letter explaining why you're interested in this position and why you'd be a great fit..." 
                                  required></textarea>
                        <small style="color: #666; margin-top: 5px; display: block;">
                            Tell us about your relevant experience, skills, and why you're interested in this position.
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="resume" class="form-label">Resume (PDF) *</label>
                        <input type="file" id="resume" name="resume" class="form-control" accept=".pdf" required>
                        <small style="color: #666; margin-top: 5px; display: block;">
                            Upload your resume as a PDF file.
                        </small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Application</button>
                        <a href="jobs.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>