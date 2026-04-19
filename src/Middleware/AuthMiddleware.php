<?php

namespace HassenNtehah\JobBoard\Middleware;

use HassenNtehah\JobBoard\Helpers\SessionHelper;

class AuthMiddleware {
    public static function handle() {
        if (!SessionHelper::isLoggedIn()) {
            SessionHelper::setFlashMessage('error', 'Please login to access this page.');
            header('Location: /auth/login');
            exit();
        }
    }
}
