<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use Bramus\Router\Router;
use Dotenv\Dotenv;
use HassenNtehah\JobBoard\Controllers\JobController;
use HassenNtehah\JobBoard\Controllers\ApplicationController;
use HassenNtehah\JobBoard\Controllers\DashboardController;
use HassenNtehah\JobBoard\Controllers\AuthController;
use HassenNtehah\JobBoard\Controllers\UserController;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Create Router instance
$router = new Router();

// Routes
// 1. Home / Jobs List
$router->get('/', function() {
    $controller = new JobController();
    $controller->index();
});

// Auth Routes
$router->get('/login', function() {
    $controller = new AuthController();
    $controller->showLogin();
});
$router->post('/login', function() {
    $controller = new AuthController();
    $controller->login();
});

$router->get('/register', function() {
    $controller = new AuthController();
    $controller->showRegister();
});
$router->post('/register', function() {
    $controller = new AuthController();
    $controller->register();
});

$router->get('/logout', function() {
    $controller = new AuthController();
    $controller->logout();
});

// Profile Routes
$router->get('/profile', function() {
    $controller = new UserController();
    $controller->showProfile();
});
$router->post('/profile', function() {
    $controller = new UserController();
    $controller->updateProfile();
});

// 2. Search Jobs
$router->get('/search', function() {
    $controller = new JobController();
    $controller->search();
});

// 3. Show Job details
$router->get('/jobs/(\d+)', function($id) {
    $controller = new JobController();
    $controller->show($id);
});

// 4. Apply to a job (Form submission)
$router->post('/apply/(\d+)', function($id) {
    $controller = new ApplicationController();
    $controller->store($id);
});

// 5. Recruiter Dashboard
$router->get('/dashboard', function() {
    $controller = new DashboardController();
    $controller->index();
});

// 6. Download CV (Secure endpoint)
$router->get('/dashboard/cv/([a-zA-Z0-9_\-\.]+)', function($filename) {
    $controller = new DashboardController();
    $controller->downloadCv($filename);
});

// 404 Handler
$router->set404(function() {
    header('HTTP/1.1 404 Not Found');
    echo "404 - Page non trouvée.";
});

// Run it!
$router->run();
