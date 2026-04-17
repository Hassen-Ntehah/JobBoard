<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class Application {
    public static function create(int $jobId, string $candidateName, string $cvFilename): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("INSERT INTO applications (job_id, candidate_name, cv_filename) VALUES (:job_id, :candidate_name, :cv_filename)");
        return $stmt->execute([
            'job_id' => $jobId,
            'candidate_name' => $candidateName,
            'cv_filename' => $cvFilename
        ]);
    }

    public static function getAllWithJobDetails(): array {
        $db = Database::getConnection();
        $stmt = $db->query("
            SELECT a.id, a.candidate_name, a.cv_filename, a.created_at, j.title as job_title 
            FROM applications a 
            JOIN jobs j ON a.job_id = j.id 
            ORDER BY a.created_at DESC
        ");
        return $stmt->fetchAll();
    }
}
