<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class Message {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM messages WHERE sender_id = ? OR receiver_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }
}
