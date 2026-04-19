<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Helpers\SessionHelper;
use HassenNtehah\JobBoard\Models\Database;

class DashboardController {
    
    public function recruiter() {
        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();
        
        // Mock data fetching for now, ideally this would be in Models
        $stmt = $db->prepare("SELECT COUNT(*) as active_jobs FROM jobs WHERE recruiter_id = ? AND status = 'active'");
        $stmt->execute([$userId]);
        $activeJobsCount = $stmt->fetch()['active_jobs'] ?? 0;

        $stmt = $db->prepare("
            SELECT COUNT(a.id) as total_applications 
            FROM applications a 
            JOIN jobs j ON a.job_id = j.id 
            WHERE j.recruiter_id = ?
        ");
        $stmt->execute([$userId]);
        $applicationsCount = $stmt->fetch()['total_applications'] ?? 0;
        
        // Fetch recent jobs
        $stmt = $db->prepare("SELECT * FROM jobs WHERE recruiter_id = ? ORDER BY created_at DESC LIMIT 5");
        $stmt->execute([$userId]);
        $recentJobs = $stmt->fetchAll();

        require __DIR__ . '/../Views/recruiter/dashboard.php';
    }

    public function jobseeker() {
        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("SELECT COUNT(*) as apps FROM applications WHERE jobseeker_id = ?");
        $stmt->execute([$userId]);
        $applicationsCount = $stmt->fetch()['apps'] ?? 0;

        $stmt = $db->prepare("SELECT COUNT(*) as saved FROM saved_jobs WHERE user_id = ?");
        $stmt->execute([$userId]);
        $savedJobsCount = $stmt->fetch()['saved'] ?? 0;

        // Recently applied jobs
        $stmt = $db->prepare("
            SELECT j.title, c.name as company_name, a.status, a.created_at 
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            JOIN companies c ON j.company_id = c.id
            WHERE a.jobseeker_id = ?
            ORDER BY a.created_at DESC LIMIT 5
        ");
        $stmt->execute([$userId]);
        $recentApplications = $stmt->fetchAll();

        require __DIR__ . '/../Views/jobseeker/dashboard.php';
    }
}
