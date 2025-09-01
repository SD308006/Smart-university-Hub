<?php
// Test file to verify the complete flow
session_start();

echo "<h2>Complete Flow Test</h2>";

// Check current session state
echo "<h3>Current Session State:</h3>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Login Status: " . (isset($_SESSION['login']) ? ($_SESSION['login'] ? 'Logged In' : 'Not Logged In') : 'Not Set') . "</p>";
echo "<p>User Name: " . (isset($_SESSION['uName']) ? $_SESSION['uName'] : 'Not Set') . "</p>";

// Test links
echo "<h3>Test Links:</h3>";
echo "<p><a href='UHab/student/base.php'>1. Landing Page (Login/Register)</a></p>";
echo "<p><a href='student_side/home.php'>2. Student Dashboard (requires login)</a></p>";
echo "<p><a href='student_side/jobs.php'>3. Jobs Section (requires login)</a></p>";
echo "<p><a href='student_side/test_access.php'>4. Quick Access to Dashboard</a></p>";

echo "<h3>All Session Variables:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Instructions
echo "<h3>Expected Flow:</h3>";
echo "<ol>";
echo "<li><strong>Step 1:</strong> Go to UHab/student/base.php - Shows login/register forms</li>";
echo "<li><strong>Step 2:</strong> Login with credentials</li>";
echo "<li><strong>Step 3:</strong> Redirects to student_side/home.php - Shows student dashboard with header.php</li>";
echo "<li><strong>Step 4:</strong> Click 'Jobs' in navigation - Goes to student_side/jobs.php</li>";
echo "<li><strong>Step 5:</strong> Browse and apply for jobs</li>";
echo "</ol>";

echo "<h3>Files Structure:</h3>";
echo "<ul>";
echo "<li><strong>UHab/student/base.php</strong> - Landing page with login/register</li>";
echo "<li><strong>student_side/header.php</strong> - Student navigation header</li>";
echo "<li><strong>student_side/home.php</strong> - Student dashboard (includes header.php)</li>";
echo "<li><strong>student_side/jobs.php</strong> - Jobs section (includes header.php)</li>";
echo "</ul>";
?> 