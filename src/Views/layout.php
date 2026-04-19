<?php
use HassenNtehah\JobBoard\Helpers\SessionHelper;
$flash = SessionHelper::getFlashMessage();
$isLoggedIn = SessionHelper::isLoggedIn();
$userRole = SessionHelper::getUserRole();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobBoard Pro</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">JobBoard <span>Pro</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (!$isLoggedIn): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/jobs">Find Jobs</a>
                        </li>
                        <li class="nav-item ms-3">
                            <a class="nav-link" href="/auth/login">Log In</a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-primary" href="/auth/choose-role">Sign Up</a>
                        </li>
                    <?php else: ?>
                        <?php if ($userRole === 'recruiter'): ?>
                            <li class="nav-item"><a class="nav-link" href="/recruiter/dashboard">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="/recruiter/my-jobs">My Jobs</a></li>
                            <li class="nav-item"><a class="nav-link" href="/recruiter/post-job">Post Job</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="/jobseeker/dashboard">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="/jobseeker/jobs">Browse Jobs</a></li>
                            <li class="nav-item"><a class="nav-link" href="/jobseeker/applications">My Applications</a></li>
                        <?php endif; ?>
                        
                        <li class="nav-item ms-3 dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-circle fs-5"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/profile">Profile Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/auth/logout">Logout</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages Toast -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <?php if ($flash): ?>
            <div class="toast align-items-center text-white bg-<?php echo $flash['type'] === 'error' ? 'danger' : 'success'; ?> border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <?php echo htmlspecialchars($flash['message']); ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <main class="min-vh-100">
        <?php echo $content ?? ''; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="mb-3">JobBoard <span class="text-primary">Pro</span></h5>
                    <p class="text-secondary">Connect with thousands of recruiters and job seekers worldwide.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">For Job Seekers</h5>
                    <ul class="list-unstyled">
                        <li><a href="/jobs" class="text-secondary text-decoration-none hover-primary">Browse Jobs</a></li>
                        <li><a href="/auth/choose-role" class="text-secondary text-decoration-none hover-primary">Create Profile</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">For Recruiters</h5>
                    <ul class="list-unstyled">
                        <li><a href="/recruiter/post-job" class="text-secondary text-decoration-none hover-primary">Post a Job</a></li>
                        <li><a href="/auth/choose-role" class="text-secondary text-decoration-none hover-primary">Create Company Profile</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-top border-secondary mt-4 pt-4 text-center text-secondary">
                &copy; <?php echo date('Y'); ?> JobBoard Pro. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide toast after 5s
        document.addEventListener('DOMContentLoaded', function () {
            var toastElList = [].slice.call(document.querySelectorAll('.toast'))
            var toastList = toastElList.map(function (toastEl) {
                return new bootstrap.Toast(toastEl, { delay: 5000 })
            });
            toastList.forEach(toast => toast.show());
        });
    </script>
</body>
</html>
