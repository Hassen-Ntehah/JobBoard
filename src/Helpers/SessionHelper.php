<?php

namespace HassenNtehah\JobBoard\Helpers;

class SessionHelper {
    public static function setFlashMessage($type, $message) {
        $_SESSION['flash_message'] = [
            'type' => $type, // 'success', 'error', 'warning', 'info'
            'message' => $message
        ];
    }

    public static function getFlashMessage() {
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $message;
        }
        return null;
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }

    public static function loginUser($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_avatar'] = $user['avatar'];
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }
}
