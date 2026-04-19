<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Helpers\SessionHelper;
use HassenNtehah\JobBoard\Models\Database;

class MessageController {
    public function index() {
        $userId = SessionHelper::getUserId();
        // Fetch conversations logic...
        require __DIR__ . '/../Views/shared/messages.php';
    }
}
