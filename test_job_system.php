<?php
// Test script for job system functionality
require_once 'db/db.php';

echo "<h1>Job System Test</h1>";

// Test 1: Check database connection
echo "<h2>Test 1: Database Connection</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM jobs");
    $result = $stmt->fetch();
    echo "✅ Database connection successful. Found {$result['count']} jobs.<br>";
} catch(PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

// Test 2: Check jobs table
echo "<h2>Test 2: Jobs Table</h2>";
try {
    $stmt = $pdo->query("SELECT * FROM jobs LIMIT 3");
    $jobs = $stmt->fetchAll();
    echo "✅ Jobs table accessible. Found " . count($jobs) . " sample jobs.<br>";
    foreach($jobs as $job) {
        echo "- {$job['title']} at {$job['company_name']}<br>";
    }
} catch(PDOException $e) {
    echo "❌ Jobs table error: " . $e->getMessage() . "<br>";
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

// Test 4: Check user_cred table
echo "<h2>Test 4: User Credentials Table</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM user_cred");
    $result = $stmt->fetch();
    echo "✅ User credentials table accessible. Found {$result['count']} users.<br>";
} catch(PDOException $e) {
    echo "❌ User credentials table error: " . $e->getMessage() . "<br>";
}

// Test 5: Check notifications table
echo "<h2>Test 5: Notifications Table</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM notifications");
    $result = $stmt->fetch();
    echo "✅ Notifications table accessible. Found {$result['count']} notifications.<br>";
} catch(PDOException $e) {
    echo "❌ Notifications table error: " . $e->getMessage() . "<br>";
}

// Test 6: Check foreign key relationships
echo "<h2>Test 6: Foreign Key Relationships</h2>";
try {
    $stmt = $pdo->query("
        SELECT a.id, u.name as student_name, j.title as job_title 
        FROM applications a 
        JOIN user_cred u ON a.student_id = u.id 
        JOIN jobs j ON a.job_id = j.id 
        LIMIT 3
    ");
    $applications = $stmt->fetchAll();
    echo "✅ Foreign key relationships working. Found " . count($applications) . " applications with user and job data.<br>";
    foreach($applications as $app) {
        echo "- {$app['student_name']} applied for {$app['job_title']}<br>";
    }
} catch(PDOException $e) {
    echo "❌ Foreign key relationship error: " . $e->getMessage() . "<br>";
}

echo "<h2>Test Complete!</h2>";
echo "<p>If all tests show ✅, the job system should be working correctly.</p>";
echo "<p><a href='student_side/jobs.php'>Go to Jobs Page</a></p>";
?> 