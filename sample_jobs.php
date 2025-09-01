<?php
// Sample job data insertion script
require_once 'db/db.php';

// Sample jobs data
$sample_jobs = [
    [
        'title' => 'Web Developer',
        'company_name' => 'Tech Solutions Inc.',
        'location' => 'New York, NY',
        'category' => 'Technology',
        'salary' => '$60,000 - $80,000',
        'description' => 'We are looking for a skilled web developer to join our team. Experience with HTML, CSS, JavaScript, and PHP required.',
        'requirements' => 'Bachelor\'s degree in Computer Science or related field. 2+ years of experience.',
        'deadline' => '2024-12-31',
        'created_at' => date('Y-m-d H:i:s')
    ],
    [
        'title' => 'Marketing Assistant',
        'company_name' => 'Global Marketing',
        'location' => 'Los Angeles, CA',
        'category' => 'Marketing',
        'salary' => '$45,000 - $55,000',
        'description' => 'Join our dynamic marketing team. Help create and execute marketing campaigns for various clients.',
        'requirements' => 'Bachelor\'s degree in Marketing or related field. Strong communication skills.',
        'deadline' => '2024-11-30',
        'created_at' => date('Y-m-d H:i:s')
    ],
    [
        'title' => 'Data Analyst',
        'company_name' => 'DataCorp',
        'location' => 'Chicago, IL',
        'category' => 'Analytics',
        'salary' => '$70,000 - $90,000',
        'description' => 'Analyze large datasets to provide insights for business decisions. Experience with SQL and Python required.',
        'requirements' => 'Master\'s degree in Statistics, Mathematics, or related field. 3+ years of experience.',
        'deadline' => '2024-12-15',
        'created_at' => date('Y-m-d H:i:s')
    ],
    [
        'title' => 'Graphic Designer',
        'company_name' => 'Creative Studio',
        'location' => 'Miami, FL',
        'category' => 'Design',
        'salary' => '$50,000 - $65,000',
        'description' => 'Create stunning visual designs for print and digital media. Proficiency in Adobe Creative Suite required.',
        'requirements' => 'Bachelor\'s degree in Graphic Design or related field. Portfolio required.',
        'deadline' => '2024-11-20',
        'created_at' => date('Y-m-d H:i:s')
    ],
    [
        'title' => 'Customer Service Representative',
        'company_name' => 'Service First',
        'location' => 'Remote',
        'category' => 'Customer Service',
        'salary' => '$35,000 - $45,000',
        'description' => 'Provide excellent customer service via phone, email, and chat. Help resolve customer issues efficiently.',
        'requirements' => 'High school diploma. Previous customer service experience preferred.',
        'deadline' => '2024-12-10',
        'created_at' => date('Y-m-d H:i:s')
    ]
];

try {
    // Check if jobs table exists and has data
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM jobs");
    $stmt->execute();
    $job_count = $stmt->fetchColumn();
    
    if ($job_count == 0) {
        // Insert sample jobs
        $stmt = $pdo->prepare("
            INSERT INTO jobs (title, company_name, location, category, salary, description, requirements, deadline, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($sample_jobs as $job) {
            $stmt->execute([
                $job['title'],
                $job['company_name'],
                $job['location'],
                $job['category'],
                $job['salary'],
                $job['description'],
                $job['requirements'],
                $job['deadline'],
                $job['created_at']
            ]);
        }
        
        echo "Sample jobs added successfully!<br>";
        echo "Added " . count($sample_jobs) . " sample jobs.<br>";
        echo "<a href='admin_side/jobs.php'>View Jobs</a> | <a href='student_side/jobs.php'>Student View</a>";
    } else {
        echo "Jobs table already has data. No sample jobs added.<br>";
        echo "<a href='admin_side/jobs.php'>View Jobs</a> | <a href='student_side/jobs.php'>Student View</a>";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?> 