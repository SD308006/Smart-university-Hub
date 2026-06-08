<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../../vendor/autoload.php';

function sendApplicationStatusEmail($applicationData) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Update with your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@gmail.com'; // Update with your email
        $mail->Password = 'your-app-password'; // Update with your password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('your-email@gmail.com', 'Job Portal');
        $mail->addAddress($applicationData['email'], $applicationData['student_name']);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Job Application Status Update - {$applicationData['job_title']}";
        
        $statusColors = [
            'Pending' => '#f6ad55',
            'Under Review' => '#4299e1',
            'Shortlisted' => '#48bb78',
            'Rejected' => '#f56565',
            'Hired' => '#38a169'
        ];
        
        $statusColor = $statusColors[$applicationData['status']] ?? '#718096';
        
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <h2 style='color: #4a5568; margin-bottom: 20px;'>Job Application Status Update</h2>
                
                <div style='background: #f7fafc; border-radius: 8px; padding: 20px; margin-bottom: 20px;'>
                    <h3 style='color: #2d3748; margin: 0 0 15px;'>Application Details</h3>
                    <p><strong>Position:</strong> {$applicationData['job_title']}</p>
                    <p><strong>Company:</strong> {$applicationData['company_name']}</p>
                    <p><strong>New Status:</strong> <span style='color: {$statusColor}; font-weight: bold;'>{$applicationData['status']}</span></p>
                </div>
                
                <div style='margin-top: 20px;'>
                    <p>Please log in to your account to view more details about your application.</p>
                    <p>If you have any questions, please don't hesitate to contact us.</p>
                </div>
                
                <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;'>
                    <p style='color: #718096; font-size: 0.9em;'>Best regards,<br>Job Portal Team</p>
                </div>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: {$mail->ErrorInfo}");
        return false;
    }
}