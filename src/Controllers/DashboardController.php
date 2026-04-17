<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Models\Application;

class DashboardController extends BaseController {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index() {
        $applications = Application::getAllWithJobDetails();
        $this->render('dashboard/index', ['applications' => $applications]);
    }

    public function downloadCv($filename) {
        $filename = basename($filename); // Extra security: strip out paths like ../
        $filepath = __DIR__ . '/../../uploads/' . $filename;

        if (!file_exists($filepath)) {
            header('HTTP/1.1 404 Not Found');
            echo "Fichier introuvable.";
            exit;
        }

        // Serve the PDF file
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        
        readfile($filepath);
        exit;
    }
}
