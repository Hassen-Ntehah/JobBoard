<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Helpers\SessionHelper;
use HassenNtehah\JobBoard\Models\Database;

class NotificationController {
    public function index() {
        $userId = SessionHelper::getUserId();
        // Fetch notifications logic...
        require __DIR__ . '/../Views/shared/notifications.php';
    }
}
