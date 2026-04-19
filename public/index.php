<?php

use HassenNtehah\JobBoard\Models\Database;

require_once __DIR__ . '/../vendor/autoload.php';

// Load Environment Variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Global helpers (e.g., flash messages)
require_once __DIR__ . '/../src/Helpers/SessionHelper.php';

// Initialize Router
require_once __DIR__ . '/../src/Routes/Router.php';
