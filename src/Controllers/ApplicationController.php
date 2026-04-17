<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Models\Job;
use HassenNtehah\JobBoard\Models\Application;

class ApplicationController extends BaseController {
    public function store($jobId) {
        $jobId = (int)$jobId;
        $job = Job::findById($jobId);
        
        if (!$job) {
            die("Job not found.");
        }

        $candidateName = htmlspecialchars(trim($_POST['candidate_name'] ?? ''));
        
        if (empty($candidateName)) {
            die("Le nom du candidat est requis.");
        }

        // Initialize file upload validation
        if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
            die("Erreur lors de l'upload du CV.");
        }

        $cvFile = $_FILES['cv'];
        
        // --- 1. Check file size (max 5MB)
        if ($cvFile['size'] > 5 * 1024 * 1024) {
            die("Le CV ne doit pas dépasser 5 Mo.");
        }

        // --- 2. Check MIME Type to ensure it's a PDF
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $cvFile['tmp_name']);
        finfo_close($finfo);

        if ($mimeType !== 'application/pdf') {
            die("Seuls les fichiers PDF sont acceptés. Type détecté: $mimeType");
        }

        // --- 3. Generate a secure, unique filename
        $ext = 'pdf'; // we force PDF extension
        $newFilename = bin2hex(random_bytes(16)) . '_' . time() . '.' . $ext;
        
        // --- 4. Move to protected uploads directory (Outside public root if possible, or protected)
        // Here we go up from Controllers, src, project_root -> uploads
        $uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
            // Put a .htaccess preventing execution just in case
            file_put_contents($uploadDir . '.htaccess', "Deny from all");
        }

        $destination = $uploadDir . $newFilename;

        if (move_uploaded_file($cvFile['tmp_name'], $destination)) {
            // Document stored successfully, now save to DB
            if (Application::create($jobId, $candidateName, $newFilename)) {
                // Redirect back to job page with a success query param
                header("Location: /jobs/$jobId?success=1");
                exit;
            } else {
                die("Erreur lors de l'enregistrement de la candidature en base de données.");
            }
        } else {
            die("Erreur lors du déplacement du fichier.");
        }
    }
}
