<?php

require_once __DIR__ . '/../../vendor/autoload.php';

// Load Environment Variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

use HassenNtehah\JobBoard\Models\Database;

try {
    $db = Database::getInstance()->getConnection();
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

$recruiterId = 2; // Default Recruiter ID from our initial seed

// 1. Create a few more companies
$companies = [
    ['name' => 'Innovatech', 'industry' => 'Technology', 'location' => 'San Francisco, CA', 'size' => '201-500'],
    ['name' => 'DesignStudio', 'industry' => 'Design', 'location' => 'Remote', 'size' => '11-50'],
    ['name' => 'FinServe', 'industry' => 'Finance', 'location' => 'London, UK', 'size' => '500+'],
    ['name' => 'MarketGenius', 'industry' => 'Marketing', 'location' => 'Austin, TX', 'size' => '51-200'],
    ['name' => 'HealthCare Plus', 'industry' => 'Healthcare', 'location' => 'Chicago, IL', 'size' => '500+'],
];

$companyIds = [1]; // TechCorp already exists

$stmt = $db->prepare("INSERT INTO companies (user_id, name, description, industry, company_size, location) VALUES (?, ?, 'A great company.', ?, ?, ?)");
foreach ($companies as $c) {
    $stmt->execute([$recruiterId, $c['name'], $c['industry'], $c['size'], $c['location']]);
    $companyIds[] = $db->lastInsertId();
}

// 2. Generate 50 Jobs
$jobTitles = [
    'Frontend Developer', 'Backend Developer', 'Full Stack Engineer', 'UX Researcher', 
    'UI Designer', 'Product Manager', 'Data Scientist', 'Marketing Manager', 
    'Financial Analyst', 'Sales Executive', 'DevOps Engineer', 'System Administrator',
    'Content Writer', 'SEO Specialist', 'HR Manager', 'Customer Support Rep'
];

$locations = ['New York, NY', 'San Francisco, CA', 'Austin, TX', 'London, UK', 'Berlin, Germany', 'Toronto, ON', 'Remote', 'Sydney, AUS'];
$jobTypes = ['full-time', 'part-time', 'contract', 'freelance', 'internship'];
$experienceLevels = ['entry', 'mid', 'senior', 'lead', 'executive'];
$locationTypes = ['remote', 'onsite', 'hybrid'];
$categories = [1, 2, 3, 4, 5]; // From initial seed (Dev, Design, Marketing, Finance, Sales)

$jobStmt = $db->prepare("
    INSERT INTO jobs 
    (recruiter_id, company_id, category_id, title, slug, description, job_type, experience_level, location_type, location, salary_min, salary_max, status, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)
");

echo "Inserting 50 diverse jobs...\n";

for ($i = 1; $i <= 50; $i++) {
    $title = $jobTitles[array_rand($jobTitles)] . " " . rand(1, 100);
    $slug = strtolower(str_replace(' ', '-', $title)) . '-' . time() . '-' . $i;
    $companyId = $companyIds[array_rand($companyIds)];
    $categoryId = $categories[array_rand($categories)];
    
    $jobType = $jobTypes[array_rand($jobTypes)];
    $expLevel = $experienceLevels[array_rand($experienceLevels)];
    $locType = $locationTypes[array_rand($locationTypes)];
    
    $location = $locType === 'remote' ? 'Remote' : $locations[array_rand($locations)];
    
    $salaryMin = rand(40, 100) * 1000;
    $salaryMax = $salaryMin + rand(20, 50) * 1000;
    
    $description = "<p>We are looking for an amazing <strong>$title</strong> to join our team.</p><p>You will be responsible for multiple core projects and will work closely with other departments.</p>";
    
    // Spread creation dates over the last 30 days
    $daysAgo = rand(0, 30);
    $createdAt = date('Y-m-d H:i:s', strtotime("-$daysAgo days"));

    $jobStmt->execute([
        $recruiterId,
        $companyId,
        $categoryId,
        $title,
        $slug,
        $description,
        $jobType,
        $expLevel,
        $locType,
        $location,
        $salaryMin,
        $salaryMax,
        $createdAt
    ]);
}

echo "Successfully inserted 50 jobs!\n";

