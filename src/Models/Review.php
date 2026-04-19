<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class Review {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByReviewedId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM reviews WHERE reviewed_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
