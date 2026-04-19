<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Models\Database;
use HassenNtehah\JobBoard\Helpers\SessionHelper;

class SearchController {
    
    public function talentSearch() {
        $db = Database::getInstance()->getConnection();
        
        $q = $_GET['q'] ?? '';
        
        // Find jobseekers (role = 'jobseeker')
        $sql = "SELECT id, first_name, last_name, email, avatar, location, bio, linkedin_url, portfolio_url 
                FROM users 
                WHERE role = 'jobseeker' AND is_active = 1";
        
        $params = [];
        if (!empty($q)) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR location LIKE ? OR bio LIKE ?)";
            $params = array_fill(0, 4, "%$q%");
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT 50";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $talents = $stmt->fetchAll();

        // Optionally, fetch skills for each talent (simplification: we'll just mock them in the view or do simple joins later)
        
        require __DIR__ . '/../Views/recruiter/talent-search.php';
    }

    public function viewTalent($id) {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("
            SELECT id, first_name, last_name, email, phone, avatar, location, bio, linkedin_url, portfolio_url, created_at 
            FROM users 
            WHERE id = ? AND role = 'jobseeker'
        ");
        $stmt->execute([$id]);
        $talent = $stmt->fetch();

        if (!$talent) {
            SessionHelper::setFlashMessage('error', 'Talent profile not found.');
            header('Location: /recruiter/talent-search');
            exit;
        }

        require __DIR__ . '/../Views/recruiter/talent-profile.php';
    }
}
