<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class SavedJob {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByUserId($userId) {
        $stmt = $this->db->prepare("
            SELECT s.*, j.title, j.slug, c.name as company_name 
            FROM saved_jobs s 
            JOIN jobs j ON s.job_id = j.id 
            JOIN companies c ON j.company_id = c.id
            WHERE s.user_id = ? 
            ORDER BY s.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
