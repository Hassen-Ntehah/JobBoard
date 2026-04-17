<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Models\User;

class UserController extends BaseController {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function showProfile() {
        $user = User::findById($_SESSION['user_id']);
        $this->render('auth/profile', ['user' => $user]);
    }

    public function updateProfile() {
        $name = trim($_POST['name'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($name)) {
            $user = User::findById($_SESSION['user_id']);
            $this->render('auth/profile', ['user' => $user, 'error' => 'Le nom est obligatoire']);
            return;
        }

        $passwordToUpdate = empty($password) ? null : $password;

        if (User::update($_SESSION['user_id'], $name, $passwordToUpdate)) {
            $_SESSION['user_name'] = $name;
            $user = User::findById($_SESSION['user_id']);
            $this->render('auth/profile', ['user' => $user, 'success' => 'Profil mis à jour avec succès']);
        } else {
            $user = User::findById($_SESSION['user_id']);
            $this->render('auth/profile', ['user' => $user, 'error' => 'Erreur lors de la mise à jour']);
        }
    }
}
