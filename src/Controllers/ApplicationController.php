<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Helpers\SessionHelper;
use HassenNtehah\JobBoard\Models\Database;

class ApplicationController {

    public function myApplications() {
        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("
            SELECT a.*, j.title, j.slug, c.name as company_name, c.logo 
            FROM applications a 
            JOIN jobs j ON a.job_id = j.id 
            JOIN companies c ON j.company_id = c.id 
            WHERE a.jobseeker_id = ? 
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$userId]);
        $applications = $stmt->fetchAll();

        require __DIR__ . '/../Views/jobseeker/my-applications.php';
    }

    public function apply() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();
        
        $jobId = $_POST['job_id'] ?? null;
        $coverLetter = $_POST['cover_letter'] ?? '';
        $expectedSalary = !empty($_POST['expected_salary']) ? $_POST['expected_salary'] : null;

        if (!$jobId) {
            SessionHelper::setFlashMessage('error', 'Invalid job selected.');
            header('Location: /jobseeker/jobs');
            exit;
        }

        // Check if already applied
        $stmt = $db->prepare("SELECT id FROM applications WHERE job_id = ? AND jobseeker_id = ?");
        $stmt->execute([$jobId, $userId]);
        if ($stmt->fetch()) {
            SessionHelper::setFlashMessage('warning', 'You have already applied for this job.');
            header('Location: /jobseeker/applications');
            exit;
        }

        // Handle file upload (mock for now, would use $_FILES)
        $resumePath = 'mock/path/to/resume.pdf';

        $sql = "INSERT INTO applications (job_id, jobseeker_id, resume_path, cover_letter, expected_salary) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        
        try {
            $stmt->execute([$jobId, $userId, $resumePath, $coverLetter, $expectedSalary]);
            
            // Increment application count on job
            $db->prepare("UPDATE jobs SET applications_count = applications_count + 1 WHERE id = ?")->execute([$jobId]);
            
            SessionHelper::setFlashMessage('success', 'Your application has been submitted successfully!');
            header('Location: /jobseeker/applications');
        } catch (\Exception $e) {
            SessionHelper::setFlashMessage('error', 'Failed to submit application. Please try again.');
            header('Location: /jobseeker/jobs');
        }
        exit;
    }
}
