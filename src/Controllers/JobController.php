<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Models\Job;

class JobController extends BaseController {
    public function index() {
        $jobs = Job::getAll();
        $this->render('jobs/index', ['jobs' => $jobs]);
    }

    public function show($id) {
        $job = Job::findById((int) $id);
        if (!$job) {
            header('HTTP/1.1 404 Not Found');
            echo "Offre non trouvée.";
            return;
        }
        $this->render('jobs/show', ['job' => $job]);
    }

    public function search() {
        $keyword = $_GET['q'] ?? '';
        $jobs = [];
        
        if (!empty(trim($keyword))) {
            $jobs = Job::search(trim($keyword));
        } else {
            $jobs = Job::getAll();
        }

        $this->render('jobs/index', ['jobs' => $jobs, 'keyword' => $keyword]);
    }
}
