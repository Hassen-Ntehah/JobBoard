<?php ob_start(); ?>

<!-- Hero Section -->
<section class="py-5" style="background-color: var(--dark-navy); color: var(--white);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4">How work <br><span class="text-primary">should work</span></h1>
                <p class="lead mb-4">Forget the old rules. You can have the best people. Right now. Right here.</p>
                <div class="d-flex gap-3">
                    <a href="/auth/choose-role?role=jobseeker" class="btn btn-primary btn-lg">Find Work</a>
                    <a href="/auth/choose-role?role=recruiter" class="btn btn-outline-light btn-lg">Find Talent</a>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team working" class="img-fluid rounded-4 shadow-lg" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-4" style="background-color: var(--primary-green); color: var(--white);">
    <div class="container">
        <form action="/jobseeker/jobs" method="GET" class="row g-2 justify-content-center">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control form-control-lg border-0" placeholder="Job title, keywords, or company">
            </div>
            <div class="col-md-3">
                <input type="text" name="location" class="form-control form-control-lg border-0" placeholder="City, state, or 'Remote'">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark btn-lg">Search Jobs</button>
            </div>
        </form>
    </div>
</section>

<!-- Categories -->
<section class="py-5 bg-white">
    <div class="container py-5">
        <h2 class="mb-5">Browse talent by category</h2>
        <div class="row g-4">
            <?php
            $categories = [
                ['Development & IT', 'fa-code', 'development-it'],
                ['Design & Creative', 'fa-pen-nib', 'design-creative'],
                ['Sales & Marketing', 'fa-bullhorn', 'sales-marketing'],
                ['Writing & Translation', 'fa-keyboard', 'writing-translation'],
                ['Admin & Customer Support', 'fa-headset', 'admin-customer-support'],
                ['Finance & Accounting', 'fa-chart-line', 'finance-accounting'],
            ];
            foreach ($categories as $cat):
            ?>
            <div class="col-md-4">
                <a href="/jobs?category=<?php echo $cat[2]; ?>" class="text-decoration-none text-dark">
                    <div class="card h-100 hover-shadow border-0 bg-light cursor-pointer transition-all">
                        <div class="card-body p-4 d-flex flex-column align-items-start">
                            <i class="fa-solid <?php echo $cat[1]; ?> fa-2x mb-3 text-primary"></i>
                            <h4 class="card-title fw-bold mb-3"><?php echo $cat[0]; ?></h4>
                            <div class="mt-auto d-flex align-items-center text-primary fw-semibold">
                                <span>Explore <i class="fa-solid fa-arrow-right ms-2"></i></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}
.cursor-pointer { cursor: pointer; }
.transition-all { transition: all 0.3s ease; }
</style>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
