<?php

use HassenNtehah\JobBoard\Middleware\AuthMiddleware;
use HassenNtehah\JobBoard\Middleware\RoleMiddleware;

$router = new \Bramus\Router\Router();

// Custom 404
$router->set404(function() {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    require __DIR__ . '/../Views/errors/404.php';
});

// Home / Landing Page
$router->get('/', function() {
    require __DIR__ . '/../Views/landing/index.php';
});

// Public Job Routes
$router->get('/jobs', '\HassenNtehah\JobBoard\Controllers\JobController@browse');
$router->get('/job/{slug}', '\HassenNtehah\JobBoard\Controllers\JobController@detail');

// Authentication Routes
$router->mount('/auth', function() use ($router) {
    $router->get('/choose-role', '\HassenNtehah\JobBoard\Controllers\AuthController@showChooseRole');
    $router->get('/register', '\HassenNtehah\JobBoard\Controllers\AuthController@showRegister');
    $router->post('/register', '\HassenNtehah\JobBoard\Controllers\AuthController@register');
    $router->get('/login', '\HassenNtehah\JobBoard\Controllers\AuthController@showLogin');
    $router->post('/login', '\HassenNtehah\JobBoard\Controllers\AuthController@login');
    $router->get('/logout', '\HassenNtehah\JobBoard\Controllers\AuthController@logout');
});

// Profile Routes (Requires Auth)
$router->mount('/profile', function() use ($router) {
    $router->before('GET|POST', '/.*', function() {
        \HassenNtehah\JobBoard\Middleware\AuthMiddleware::handle();
    });
    
    $router->get('/', '\HassenNtehah\JobBoard\Controllers\ProfileController@show');
    $router->post('/update', '\HassenNtehah\JobBoard\Controllers\ProfileController@update');
    $router->get('/company', '\HassenNtehah\JobBoard\Controllers\ProfileController@company');
    $router->post('/company/update', '\HassenNtehah\JobBoard\Controllers\ProfileController@updateCompany');
});

// Recruiter Routes
$router->mount('/recruiter', function() use ($router) {
    $router->before('GET|POST', '/.*', function() {
        RoleMiddleware::handle('recruiter');
    });

    $router->get('/dashboard', '\HassenNtehah\JobBoard\Controllers\DashboardController@recruiter');
    $router->get('/post-job', '\HassenNtehah\JobBoard\Controllers\JobController@showPostJob');
    $router->post('/post-job', '\HassenNtehah\JobBoard\Controllers\JobController@postJob');
    $router->get('/my-jobs', '\HassenNtehah\JobBoard\Controllers\JobController@myJobs');
    $router->get('/job/{id}/applicants', '\HassenNtehah\JobBoard\Controllers\JobController@applicants');
    $router->get('/talent-search', '\HassenNtehah\JobBoard\Controllers\SearchController@talentSearch');
    $router->get('/talent/{id}', '\HassenNtehah\JobBoard\Controllers\SearchController@viewTalent');
    // ... more recruiter routes
});

// Job Seeker Routes
$router->mount('/jobseeker', function() use ($router) {
    $router->before('GET|POST', '/.*', function() {
        RoleMiddleware::handle('jobseeker');
    });

    $router->get('/dashboard', '\HassenNtehah\JobBoard\Controllers\DashboardController@jobseeker');
    $router->get('/jobs', '\HassenNtehah\JobBoard\Controllers\JobController@browse'); // Kept for backwards compatibility
    $router->get('/job/{slug}', '\HassenNtehah\JobBoard\Controllers\JobController@detail'); // Kept for backwards compatibility
    $router->post('/job/{id}/toggle-save', '\HassenNtehah\JobBoard\Controllers\JobController@toggleSave');
    $router->get('/applications', '\HassenNtehah\JobBoard\Controllers\ApplicationController@myApplications');
    $router->post('/apply', '\HassenNtehah\JobBoard\Controllers\ApplicationController@apply');
    // ... more jobseeker routes
});

// Shared Authenticated Routes
$router->mount('/account', function() use ($router) {
    $router->before('GET|POST', '/.*', function() {
        AuthMiddleware::handle();
    });
    
    $router->get('/messages', '\HassenNtehah\JobBoard\Controllers\MessageController@index');
    $router->get('/notifications', '\HassenNtehah\JobBoard\Controllers\NotificationController@index');
});

// Run it!
$router->run();
