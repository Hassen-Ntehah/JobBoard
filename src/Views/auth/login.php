<?php ob_start(); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5 text-center">
                    <h2 class="mb-4 fw-bold">Log in to JobBoard Pro</h2>
                    
                    <form action="/auth/login" method="POST" class="text-start">
                        <div class="mb-3">
                            <label class="form-label"><i class="fa-solid fa-user me-2"></i>Email address</label>
                            <input type="email" name="email" class="form-control" required placeholder="name@example.com">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label"><i class="fa-solid fa-lock me-2"></i>Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Password">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mb-4">Log In</button>
                    </form>

                    <div class="d-flex align-items-center justify-content-center mt-4">
                        <span class="text-secondary bg-white px-3">New to JobBoard Pro?</span>
                    </div>

                    <a href="/auth/choose-role" class="btn btn-outline-primary w-100 py-2 mt-4">Sign Up</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
