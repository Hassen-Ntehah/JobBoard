<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class Job {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM jobs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM jobs WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
}
