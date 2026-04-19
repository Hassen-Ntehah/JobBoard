<?php ob_start(); ?>

<div class="container py-4">
    <div class="mb-4">
        <a href="javascript:history.back()" class="text-decoration-none text-muted">
            <i class="fa-solid fa-arrow-left me-2"></i>Back to Search
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <!-- Sidebar Profile Card -->
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4 text-center">
                    <?php if($talent['avatar']): ?>
                        <img src="<?php echo htmlspecialchars($talent['avatar']); ?>" class="rounded-circle mb-3 border shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle mb-3 d-flex align-items-center justify-content-center fw-bold display-4 mx-auto border" style="width: 150px; height: 150px;">
                            <?php echo strtoupper(substr($talent['first_name'], 0, 1) . substr($talent['last_name'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    
                    <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($talent['first_name'] . ' ' . $talent['last_name']); ?></h3>
                    <p class="text-muted mb-3"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($talent['location'] ?? 'Remote'); ?></p>
                    
                    <div class="d-grid gap-2 mb-4">
                        <button class="btn btn-primary btn-lg"><i class="fa-solid fa-paper-plane me-2"></i>Send Message</button>
                        <button class="btn btn-outline-secondary"><i class="fa-solid fa-file-pdf me-2"></i>Request Resume</button>
                    </div>

                    <div class="text-start border-top pt-3">
                        <h6 class="fw-bold mb-3">Contact Information</h6>
                        <p class="mb-2"><i class="fa-solid fa-envelope text-muted me-2 w-20px"></i> <a href="mailto:<?php echo htmlspecialchars($talent['email']); ?>" class="text-decoration-none"><?php echo htmlspecialchars($talent['email']); ?></a></p>
                        <?php if($talent['phone']): ?>
                            <p class="mb-2"><i class="fa-solid fa-phone text-muted me-2 w-20px"></i> <?php echo htmlspecialchars($talent['phone']); ?></p>
                        <?php endif; ?>
                        
                        <h6 class="fw-bold mt-4 mb-3">Online Presence</h6>
                        <?php if($talent['linkedin_url']): ?>
                            <p class="mb-2"><i class="fa-brands fa-linkedin text-muted me-2 w-20px"></i> <a href="<?php echo htmlspecialchars($talent['linkedin_url']); ?>" target="_blank" class="text-decoration-none">LinkedIn Profile</a></p>
                        <?php endif; ?>
                        <?php if($talent['portfolio_url']): ?>
                            <p class="mb-2"><i class="fa-solid fa-globe text-muted me-2 w-20px"></i> <a href="<?php echo htmlspecialchars($talent['portfolio_url']); ?>" target="_blank" class="text-decoration-none">Personal Website</a></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold border-bottom pb-3 mb-4">About</h4>
                    <?php if($talent['bio']): ?>
                        <div class="text-secondary" style="line-height: 1.8;">
                            <?php echo nl2br(htmlspecialchars($talent['bio'])); ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted fst-italic">This candidate hasn't provided a professional bio yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold border-bottom pb-3 mb-4">Top Skills</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <!-- Mock Skills, since skills table is separate and needs many-to-many relationship -->
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">PHP</span>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">Laravel</span>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">JavaScript</span>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">Vue.js</span>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">MySQL</span>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">Git</span>
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6 fw-normal">Agile</span>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold border-bottom pb-3 mb-4">Experience</h4>
                    <!-- Placeholder for actual experience records -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">Senior Software Engineer</h5>
                        <p class="text-muted mb-2">Tech Solutions Inc. • Jan 2021 - Present</p>
                        <ul class="text-secondary">
                            <li>Developed and maintained core web applications using PHP and Laravel.</li>
                            <li>Mentored junior developers and conducted code reviews.</li>
                            <li>Optimized database queries, reducing load times by 40%.</li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Web Developer</h5>
                        <p class="text-muted mb-2">Digital Agency Co. • Jun 2018 - Dec 2020</p>
                        <ul class="text-secondary">
                            <li>Built custom CMS solutions for various enterprise clients.</li>
                            <li>Integrated third-party APIs for payment processing and CRM.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.w-20px { width: 20px; text-align: center; }
</style>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
