<?php 
$role = $_GET['role'] ?? 'jobseeker';
$isRecruiter = $role === 'recruiter';
ob_start(); 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Sign up to <?php echo $isRecruiter ? 'hire talent' : 'find work'; ?></h2>
                    
                    <form action="/auth/register" method="POST">
                        <input type="hidden" name="role" value="<?php echo htmlspecialchars($role); ?>">
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">First Name</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                        </div>

                        <?php if ($isRecruiter): ?>
                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control" required>
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Work Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required minlength="8">
                            <div class="form-text text-secondary mt-2">At least 8 characters.</div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required minlength="8">
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label text-secondary" for="terms">
                                Yes, I understand and agree to the JobBoard Pro Terms of Service, including the User Agreement and Privacy Policy.
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Create my account</button>
                    </form>
                    
                    <p class="text-center mt-3 mb-0 text-secondary">
                        Already have an account? <a href="/auth/login" class="fw-semibold">Log In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
