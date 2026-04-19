<?php ob_start(); ?>

<div class="container py-5 text-center min-vh-100 d-flex flex-column justify-content-center align-items-center">
    <div class="mb-4">
        <i class="fa-solid fa-lock text-danger" style="font-size: 6rem;"></i>
    </div>
    <h1 class="display-1 fw-bold text-danger mb-3">403</h1>
    <h3 class="fw-bold mb-4">Access Denied</h3>
    <p class="text-muted lead mb-5 max-w-md mx-auto">
        You don't have permission to access this page. If you believe this is an error, please contact support.
    </p>
    <div class="d-flex gap-3 justify-content-center">
        <button onclick="history.back()" class="btn btn-outline-secondary btn-lg px-4">Go Back</button>
        <a href="/" class="btn btn-primary btn-lg px-5">Go Home</a>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
