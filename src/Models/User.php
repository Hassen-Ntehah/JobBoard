<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;

class User {
    
    public static function create(string $name, string $email, string $password): bool {
        $db = Database::getConnection();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ]);
    }

    public static function findByEmail(string $email): ?array {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function findById(int $id): ?array {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function update(int $id, string $name, ?string $password = null): bool {
        $db = Database::getConnection();
        
        if ($password) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET name = :name, password = :password WHERE id = :id");
            return $stmt->execute([
                'id' => $id,
                'name' => $name,
                'password' => $hashedPassword
            ]);
        } else {
            $stmt = $db->prepare("UPDATE users SET name = :name WHERE id = :id");
            return $stmt->execute([
                'id' => $id,
                'name' => $name
            ]);
        }
    }
}
