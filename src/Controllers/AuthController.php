<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Models\User;

class AuthController extends BaseController {

    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }
        $this->render('auth/login');
    }

    public function login() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: /dashboard');
            exit;
        } else {
            // Login failed
            $this->render('auth/login', ['error' => 'Email ou mot de passe incorrect']);
        }
    }

    public function showRegister() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }
        $this->render('auth/register');
    }

    public function register() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $this->render('auth/register', ['error' => 'Tous les champs sont requis']);
            return;
        }

        if (User::findByEmail($email)) {
            $this->render('auth/register', ['error' => 'Cet email est déjà utilisé']);
            return;
        }

        if (User::create($name, $email, $password)) {
            $user = User::findByEmail($email);
            // Login automatically after registration
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: /dashboard');
            exit;
        } else {
            $this->render('auth/register', ['error' => 'Une erreur est survenue lors de l\'enregistrement']);
        }
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
