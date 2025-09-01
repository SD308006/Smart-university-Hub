<?php
// Simple test for job system
require_once 'db/db.php';

echo "<h1>Simple Job System Test</h1>";

// Test 1: Check database connection
echo "<h2>Test 1: Database Connection</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM jobs");
    $result = $stmt->fetch();
    echo "✅ Database connection successful. Found {$result['count']} jobs.<br>";
} catch(PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

// Test 2: Check user_cred table
echo "<h2>Test 2: User Credentials</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM user_cred WHERE status = 1");
    $result = $stmt->fetch();
    echo "✅ User credentials table accessible. Found {$result['count']} active users.<br>";
} catch(PDOException $e) {
    echo "❌ User credentials error: " . $e->getMessage() . "<br>";
}

// Test 3: Check applications table
echo "<h2>Test 3: Applications Table</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM applications");
    $result = $stmt->fetch();
    echo "✅ Applications table accessible. Found {$result['count']} applications.<br>";
} catch(PDOException $e) {
    echo "❌ Applications table error: " . $e->getMessage() . "<br>";
}

echo "<h2>How to Test:</h2>";
echo "<ol>";
echo "<li>Import the updated <code>university_hub.sql</code> file into your database</li>";
echo "<li>Go to: <a href='UHab/student/base.php'>Login Page</a></li>";
echo "<li>Login with: <strong>Email:</strong> oroni123@gmail.com <strong>Password:</strong> oroni123</li>";
echo "<li>After login, go to: <a href='student_side/jobs.php'>Jobs Page</a></li>";
echo "<li>Try applying for a job and check your applications</li>";
echo "</ol>";

echo "<h2>Available Test Accounts:</h2>";
echo "<ul>";
echo "<li><strong>Email:</strong> oroni123@gmail.com <strong>Password:</strong> oroni123</li>";
echo "<li><strong>Email:</strong> rahman@gmail.com <strong>Password:</strong> rahman123</li>";
echo "<li><strong>Email:</strong> meherun@gmail.com <strong>Password:</strong> meher123</li>";
echo "<li><strong>Email:</strong> simaakter@gmail.com <strong>Password:</strong> sima123</li>";
echo "</ul>";
?> 