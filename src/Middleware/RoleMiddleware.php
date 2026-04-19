<?php

namespace HassenNtehah\JobBoard\Middleware;

use HassenNtehah\JobBoard\Helpers\SessionHelper;

class RoleMiddleware {
    public static function handle($role) {
        AuthMiddleware::handle(); // Ensure logged in first
        
        if (SessionHelper::getUserRole() !== $role) {
            SessionHelper::setFlashMessage('error', 'You do not have permission to access this page.');
            header('Location: /errors/403');
            exit();
        }
    }
}
