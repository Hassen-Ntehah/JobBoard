<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Helpers\SessionHelper;
use HassenNtehah\JobBoard\Models\Database;

class ProfileController {
    
    public function show() {
        $userId = SessionHelper::getUserId();
        if (!$userId) {
            header('Location: /auth/login');
            exit;
        }

        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        require __DIR__ . '/../Views/profile/show.php';
    }

    public function company() {
        $userId = SessionHelper::getUserId();
        if (!$userId) {
            header('Location: /auth/login');
            exit;
        }

        if (SessionHelper::getUserRole() !== 'recruiter') {
            SessionHelper::setFlashMessage('error', 'Access denied.');
            header('Location: /profile');
            exit;
        }
        
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("SELECT * FROM companies WHERE user_id = ?");
        $stmt->execute([$userId]);
        $company = $stmt->fetch();

        require __DIR__ . '/../Views/profile/company.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $userId = SessionHelper::getUserId();
        if (!$userId) {
            header('Location: /auth/login');
            exit;
        }

        $db = Database::getInstance()->getConnection();
        
        $firstName = $_POST['first_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $location = $_POST['location'] ?? '';
        $bio = $_POST['bio'] ?? '';
        $linkedinUrl = $_POST['linkedin_url'] ?? '';
        $portfolioUrl = $_POST['portfolio_url'] ?? '';
        
        // Basic update query without avatar logic for now
        $stmt = $db->prepare("UPDATE users SET first_name=?, last_name=?, phone=?, location=?, bio=?, linkedin_url=?, portfolio_url=? WHERE id=?");
        $stmt->execute([$firstName, $lastName, $phone, $location, $bio, $linkedinUrl, $portfolioUrl, $userId]);
        
        SessionHelper::setFlashMessage('success', 'Profile updated successfully!');
        header('Location: /profile');
        exit;
    }

    public function updateCompany() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $userId = SessionHelper::getUserId();
        if (!$userId || SessionHelper::getUserRole() !== 'recruiter') {
            header('Location: /profile');
            exit;
        }
        
        $db = Database::getInstance()->getConnection();
        
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $industry = $_POST['industry'] ?? '';
        $companySize = $_POST['company_size'] ?? '';
        $location = $_POST['location'] ?? '';
        $foundedYear = !empty($_POST['founded_year']) ? $_POST['founded_year'] : null;
        $website = $_POST['website'] ?? '';
        
        $stmt = $db->prepare("SELECT id FROM companies WHERE user_id = ?");
        $stmt->execute([$userId]);
        $exists = $stmt->fetch();
        
        if ($exists) {
            $stmt = $db->prepare("UPDATE companies SET name=?, description=?, industry=?, company_size=?, location=?, founded_year=?, website=? WHERE user_id=?");
            $stmt->execute([$name, $description, $industry, $companySize, $location, $foundedYear, $website, $userId]);
        } else {
            $stmt = $db->prepare("INSERT INTO companies (user_id, name, description, industry, company_size, location, founded_year, website) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $name, $description, $industry, $companySize, $location, $foundedYear, $website]);
        }
        
        SessionHelper::setFlashMessage('success', 'Company profile updated successfully!');
        header('Location: /profile/company');
        exit;
    }
}
