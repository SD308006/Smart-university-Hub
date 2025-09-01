<?php
// Test file to verify the complete login and dashboard flow
session_start();

echo "<h2>Complete Flow Test</h2>";

// Check current session state
echo "<h3>Current Session State:</h3>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Login Status: " . (isset($_SESSION['login']) ? ($_SESSION['login'] ? 'Logged In' : 'Not Logged In') : 'Not Set') . "</p>";
echo "<p>User Name: " . (isset($_SESSION['uName']) ? $_SESSION['uName'] : 'Not Set') . "</p>";

// Test links
echo "<h3>Test Links:</h3>";
echo "<p><a href='UHab/student/header.php'>UHab Student Login</a></p>";
echo "<p><a href='UHab/student/base.php'>Student Dashboard (requires login)</a></p>";
echo "<p><a href='student_side/test_access.php'>Quick Access to Dashboard</a></p>";
echo "<p><a href='student_side/home.php'>Student Side Home</a></p>";

echo "<h3>All Session Variables:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Instructions
echo "<h3>Instructions:</h3>";
echo "<ol>";
echo "<li>Click 'UHab Student Login' to go to the login page</li>";
echo "<li>Login with your credentials</li>";
echo "<li>You should be redirected to the student dashboard (base.php)</li>";
echo "<li>The dashboard should show the same interface as student_side/home.php</li>";
echo "<li>Or click 'Quick Access to Dashboard' for immediate access</li>";
echo "</ol>";

echo "<h3>Expected Flow:</h3>";
echo "<p>1. Login → 2. Redirect to /Meher/UHab/student/base.php → 3. Show student dashboard</p>";
?> 