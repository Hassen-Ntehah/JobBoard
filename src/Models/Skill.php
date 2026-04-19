<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class Skill {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findAll() {
        $stmt = $this->db->prepare("SELECT * FROM skills ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
