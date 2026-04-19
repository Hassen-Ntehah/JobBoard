<?php

namespace HassenNtehah\JobBoard\Controllers;

use HassenNtehah\JobBoard\Models\User;
use HassenNtehah\JobBoard\Models\Company;
use HassenNtehah\JobBoard\Helpers\SessionHelper;

class AuthController {
    
    public function showChooseRole() {
        if (SessionHelper::isLoggedIn()) {
            $this->redirectBasedOnRole();
        }
        require __DIR__ . '/../Views/auth/choose-role.php';
    }

    public function showRegister() {
        if (SessionHelper::isLoggedIn()) {
            $this->redirectBasedOnRole();
        }
        $role = $_GET['role'] ?? 'jobseeker';
        if (!in_array($role, ['recruiter', 'jobseeker'])) {
            $role = 'jobseeker';
        }
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        // CSRF Token validation could go here
        
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'jobseeker';

        // Basic validation
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            SessionHelper::setFlashMessage('error', 'All fields are required.');
            header("Location: /auth/register?role=$role");
            exit;
        }

        if ($password !== $confirmPassword) {
            SessionHelper::setFlashMessage('error', 'Passwords do not match.');
            header("Location: /auth/register?role=$role");
            exit;
        }

        $userModel = new User();
        
        if ($userModel->findByEmail($email)) {
            SessionHelper::setFlashMessage('error', 'Email is already registered.');
            header("Location: /auth/register?role=$role");
            exit;
        }

        try {
            $userId = $userModel->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => $password,
                'role' => $role
            ]);

            // If recruiter, optionally create an empty company profile
            if ($role === 'recruiter') {
                $companyModel = new Company();
                $companyName = trim($_POST['company_name'] ?? $firstName . "'s Company");
                $companyModel->create([
                    'user_id' => $userId,
                    'name' => $companyName,
                ]);
            }

            // Auto login
            $user = $userModel->findById($userId);
            SessionHelper::loginUser($user);
            SessionHelper::setFlashMessage('success', 'Registration successful! Welcome to JobBoard Pro.');
            
            $this->redirectBasedOnRole();

        } catch (\Exception $e) {
            SessionHelper::setFlashMessage('error', 'An error occurred during registration.');
            header("Location: /auth/register?role=$role");
            exit;
        }
    }

    public function showLogin() {
        if (SessionHelper::isLoggedIn()) {
            $this->redirectBasedOnRole();
        }
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            SessionHelper::loginUser($user);
            SessionHelper::setFlashMessage('success', 'Welcome back!');
            $this->redirectBasedOnRole();
        } else {
            SessionHelper::setFlashMessage('error', 'Invalid email or password.');
            header('Location: /auth/login');
            exit;
        }
    }

    public function logout() {
        SessionHelper::logout();
        SessionHelper::setFlashMessage('success', 'You have been logged out.');
        header('Location: /auth/login');
        exit;
    }

    private function redirectBasedOnRole() {
        $role = SessionHelper::getUserRole();
        if ($role === 'recruiter') {
            header('Location: /recruiter/dashboard');
        } else if ($role === 'admin') {
            header('Location: /admin/dashboard');
        } else {
            header('Location: /jobseeker/dashboard');
        }
        exit;
    }
}
