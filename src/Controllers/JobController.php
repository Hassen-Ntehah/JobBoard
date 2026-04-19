<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Helpers\SessionHelper;
use HassenNtehah\JobBoard\Models\Database;

class JobController {
    
    public function showPostJob() {
        require __DIR__ . '/../Views/recruiter/post-job.php';
    }

    public function postJob() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();

        // Get company ID for this recruiter
        $stmt = $db->prepare("SELECT id FROM companies WHERE user_id = ?");
        $stmt->execute([$userId]);
        $company = $stmt->fetch();
        
        if (!$company) {
            SessionHelper::setFlashMessage('error', 'Please set up your company profile first.');
            header('Location: /profile/company');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 1);
        $job_type = $_POST['job_type'] ?? 'full-time';
        $experience_level = $_POST['experience_level'] ?? 'mid';
        $description = $_POST['description'] ?? '';
        $location_type = $_POST['location_type'] ?? 'remote';
        $location = $_POST['location'] ?? null;
        $salary_min = !empty($_POST['salary_min']) ? $_POST['salary_min'] : null;
        $salary_max = !empty($_POST['salary_max']) ? $_POST['salary_max'] : null;
        $status = $_POST['status'] ?? 'active';

        // generate slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title))) . '-' . time();

        $sql = "INSERT INTO jobs (recruiter_id, company_id, category_id, title, slug, description, job_type, experience_level, location_type, location, salary_min, salary_max, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($sql);
        
        try {
            $stmt->execute([
                $userId, $company['id'], $category_id, $title, $slug, $description, $job_type, $experience_level, $location_type, $location, $salary_min, $salary_max, $status
            ]);
            
            SessionHelper::setFlashMessage('success', 'Job posted successfully!');
            header('Location: /recruiter/my-jobs');
            
        } catch (\Exception $e) {
            SessionHelper::setFlashMessage('error', 'Failed to post job. Please try again.');
            header('Location: /recruiter/post-job');
        }
        exit;
    }

    public function myJobs() {
        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("SELECT * FROM jobs WHERE recruiter_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $jobs = $stmt->fetchAll();
        
        require __DIR__ . '/../Views/recruiter/my-jobs.php';
    }

    public function browse() {
        $db = Database::getInstance()->getConnection();
        $q = $_GET['q'] ?? '';
        $location = $_GET['location'] ?? '';
        $categorySlug = $_GET['category'] ?? '';
        
        $sql = "SELECT j.*, c.name as company_name, c.logo, cat.name as category_name 
                FROM jobs j 
                JOIN companies c ON j.company_id = c.id 
                JOIN categories cat ON j.category_id = cat.id
                WHERE j.status = 'active'";
        
        $params = [];
        if (!empty($q)) {
            $sql .= " AND (j.title LIKE ? OR c.name LIKE ?)";
            $params[] = "%$q%";
            $params[] = "%$q%";
        }
        
        if (!empty($location)) {
            $sql .= " AND j.location LIKE ?";
            $params[] = "%$location%";
        }

        if (!empty($categorySlug)) {
            $sql .= " AND cat.slug = ?";
            $params[] = $categorySlug;
        }
        
        $types = $_GET['type'] ?? [];
        $experiences = $_GET['experience'] ?? [];
        $locationTypes = $_GET['location_type'] ?? [];

        if (!empty($types) && is_array($types)) {
            $placeholders = str_repeat('?,', count($types) - 1) . '?';
            $sql .= " AND j.job_type IN ($placeholders)";
            $params = array_merge($params, $types);
        }
        
        if (!empty($experiences) && is_array($experiences)) {
            $placeholders = str_repeat('?,', count($experiences) - 1) . '?';
            $sql .= " AND j.experience_level IN ($placeholders)";
            $params = array_merge($params, $experiences);
        }
        
        if (!empty($locationTypes) && is_array($locationTypes)) {
            $placeholders = str_repeat('?,', count($locationTypes) - 1) . '?';
            $sql .= " AND j.location_type IN ($placeholders)";
            $params = array_merge($params, $locationTypes);
        }

        $sql .= " ORDER BY j.created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $jobs = $stmt->fetchAll();

        $savedJobIds = [];
        if (SessionHelper::isLoggedIn() && SessionHelper::getUserRole() === 'jobseeker') {
            $stmt = $db->prepare("SELECT job_id FROM saved_jobs WHERE user_id = ?");
            $stmt->execute([SessionHelper::getUserId()]);
            $savedJobIds = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        }

        require __DIR__ . '/../Views/jobseeker/browse-jobs.php';
    }

    public function detail($slug) {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("
            SELECT j.*, c.name as company_name, c.logo, c.description as company_desc 
            FROM jobs j 
            JOIN companies c ON j.company_id = c.id 
            WHERE j.slug = ?
        ");
        $stmt->execute([$slug]);
        $job = $stmt->fetch();

        if (!$job) {
            header("HTTP/1.0 404 Not Found");
            require __DIR__ . '/../Views/errors/404.php';
            exit;
        }

        // Increment view count
        $db->prepare("UPDATE jobs SET views_count = views_count + 1 WHERE id = ?")->execute([$job['id']]);

        $isSaved = false;
        if (SessionHelper::isLoggedIn() && SessionHelper::getUserRole() === 'jobseeker') {
            $stmt = $db->prepare("SELECT id FROM saved_jobs WHERE user_id = ? AND job_id = ?");
            $stmt->execute([SessionHelper::getUserId(), $job['id']]);
            $isSaved = (bool) $stmt->fetch();
        }

        require __DIR__ . '/../Views/jobseeker/job-detail.php';
    }

    public function applicants($jobId) {
        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();
        
        // Verify job belongs to this recruiter
        $stmt = $db->prepare("SELECT title FROM jobs WHERE id = ? AND recruiter_id = ?");
        $stmt->execute([$jobId, $userId]);
        $job = $stmt->fetch();
        
        if (!$job) {
            SessionHelper::setFlashMessage('error', 'Job not found or access denied.');
            header('Location: /recruiter/my-jobs');
            exit;
        }

        // Fetch applications
        $stmt = $db->prepare("
            SELECT a.*, u.first_name, u.last_name, u.avatar, u.location 
            FROM applications a 
            JOIN users u ON a.jobseeker_id = u.id 
            WHERE a.job_id = ? 
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$jobId]);
        $applicants = $stmt->fetchAll();

        // Group by status for Kanban board
        $columns = [
            'pending' => [], 'reviewed' => [], 'shortlisted' => [], 
            'interview' => [], 'offered' => [], 'hired' => [], 'rejected' => []
        ];
        
        foreach ($applicants as $app) {
            $columns[$app['status']][] = $app;
        }

        require __DIR__ . '/../Views/recruiter/applicants.php';
    }

    public function toggleSave($jobId) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $userId = SessionHelper::getUserId();
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("SELECT id FROM saved_jobs WHERE user_id = ? AND job_id = ?");
        $stmt->execute([$userId, $jobId]);
        $exists = $stmt->fetch();
        
        if ($exists) {
            $db->prepare("DELETE FROM saved_jobs WHERE user_id = ? AND job_id = ?")->execute([$userId, $jobId]);
            $isSaved = false;
        } else {
            $db->prepare("INSERT INTO saved_jobs (user_id, job_id) VALUES (?, ?)")->execute([$userId, $jobId]);
            $isSaved = true;
        }

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'saved' => $isSaved]);
        exit;
    }
}
