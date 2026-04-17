<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class Job {
    public static function getAll(): array {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM jobs ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM jobs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function search(string $keyword): array {
        $db = Database::getConnection();
        // Simple SQL LIKE search
        $stmt = $db->prepare("SELECT * FROM jobs WHERE title LIKE :keyword OR description LIKE :keyword ORDER BY created_at DESC");
        $stmt->execute(['keyword' => '%' . $keyword . '%']);
        return $stmt->fetchAll();
    }
}
