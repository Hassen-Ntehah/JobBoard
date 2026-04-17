<?php

namespace HassenNtehah\JobBoard\Models;

use PDO;
use PDOException;

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                $dbPath = $_ENV['DB_DATABASE'] ?? '../db/database.sqlite';
                $dbFullPath = __DIR__ . '/../../' . ltrim($dbPath, './');
                
                self::$instance = new PDO("sqlite:" . $dbFullPath);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

                self::initializeTables();
            } catch (PDOException $e) {
                die("Connection failed: " . $e->getMessage());
            }
        }
        return self::$instance;
    }

    private static function initializeTables(): void {
        $db = self::$instance;

        // Jobs table
        $db->exec("
            CREATE TABLE IF NOT EXISTS jobs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Applications table
        $db->exec("
            CREATE TABLE IF NOT EXISTS applications (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                job_id INTEGER NOT NULL,
                candidate_name TEXT NOT NULL,
                cv_filename TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
            )
        ");

        // Users table for Authentication
        $db->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Seed some initial data if empty
        $stmt = $db->query("SELECT COUNT(*) FROM jobs");
        if ($stmt && $stmt->fetchColumn() == 0) {
            $db->exec("
                INSERT INTO jobs (title, description) VALUES 
                ('Développeur Full-Stack PHP', 'Nous recherchons un développeur PHP expérimenté avec une bonne maîtrise de Laravel et Vue.js.'),
                ('Designer UI/UX', 'Rejoignez notre équipe pour créer des expériences utilisateur exceptionnelles et modernes.'),
                ('Ingénieur DevOps', 'Mission : automatiser les déploiements et gérer notre infrastructure cloud AWS.')
            ");
        }
    }
}
