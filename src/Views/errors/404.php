<?php ob_start(); ?>

<div class="container py-5 text-center min-vh-100 d-flex flex-column justify-content-center align-items-center">
    <div class="mb-4">
        <i class="fa-solid fa-compass text-secondary" style="font-size: 6rem;"></i>
    </div>
    <h1 class="display-1 fw-bold text-primary mb-3">404</h1>
    <h3 class="fw-bold mb-4">Page Not Found</h3>
    <p class="text-muted lead mb-5 max-w-md mx-auto">
        Oops! The page you're looking for doesn't exist or has been moved.
    </p>
    <a href="/" class="btn btn-primary btn-lg px-5">Go Back Home</a>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
