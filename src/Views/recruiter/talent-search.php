<?php ob_start(); ?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-4">Discover Top Talent</h2>
            <form action="/recruiter/talent-search" method="GET" class="card border-0 shadow-sm">
                <div class="card-body p-2 d-flex align-items-center">
                    <i class="fa-solid fa-search text-muted ms-3 me-2"></i>
                    <input type="text" name="q" class="form-control border-0 shadow-none fs-5" placeholder="Search by skills, title, or keywords" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                    <button type="submit" class="btn btn-primary px-4 py-2 ms-2">Search</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">Filters</h5>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Availability</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="avail-now" checked>
                            <label class="form-check-label" for="avail-now">Available Now</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="avail-2w">
                            <label class="form-check-label" for="avail-2w">Within 2 Weeks</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Experience Level</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="mid">
                            <label class="form-check-label" for="mid">Mid Level (3-5 yrs)</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="senior">
                            <label class="form-check-label" for="senior">Senior (5+ yrs)</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Location</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="loc-remote" checked>
                            <label class="form-check-label" for="loc-remote">Open to Remote</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="loc-relocate">
                            <label class="form-check-label" for="loc-relocate">Willing to Relocate</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Talent Results -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-semibold mb-0"><?php echo count($talents); ?> candidates found</h5>
                <select class="form-select w-auto border-0 bg-light">
                    <option>Sort by: Best Match</option>
                    <option>Sort by: Newest</option>
                </select>
            </div>

            <?php if(empty($talents)): ?>
                <div class="card border-0 shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="fa-solid fa-users-slash fa-3x mb-3 text-light"></i>
                        <h4 class="fw-bold">No talent found</h4>
                        <p class="text-muted">Try adjusting your keywords or filters.</p>
                        <a href="/recruiter/talent-search" class="btn btn-outline-primary mt-2">Clear all filters</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach($talents as $talent): ?>
                    <div class="card border-0 shadow-sm talent-card transition-all">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-2 d-none d-md-flex align-items-center justify-content-center">
                                    <?php if($talent['avatar']): ?>
                                        <img src="<?php echo htmlspecialchars($talent['avatar']); ?>" class="rounded-circle img-fluid" style="width: 80px; height: 80px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3" style="width: 80px; height: 80px;">
                                            <?php echo strtoupper(substr($talent['first_name'], 0, 1) . substr($talent['last_name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-7">
                                    <h4 class="fw-bold mb-1"><a href="#" class="text-dark text-decoration-none hover-primary"><?php echo htmlspecialchars($talent['first_name'] . ' ' . $talent['last_name']); ?></a></h4>
                                    <p class="text-muted mb-2">
                                        <i class="fa-solid fa-location-dot me-1"></i> <?php echo htmlspecialchars($talent['location'] ?? 'Remote / Open to Location'); ?> 
                                    </p>
                                    
                                    <p class="text-secondary mb-3 talent-snippet">
                                        <?php echo htmlspecialchars(substr(strip_tags($talent['bio'] ?? 'Experienced professional looking for new opportunities and challenges in a dynamic environment.'), 0, 150)) . '...'; ?>
                                    </p>

                                    <!-- Mock Skills Tags -->
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-normal">PHP</span>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-normal">Laravel</span>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-normal">JavaScript</span>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-normal">MySQL</span>
                                    </div>
                                </div>
                                <div class="col-md-3 d-flex flex-column justify-content-center align-items-end mt-3 mt-md-0 border-start">
                                    <div class="text-end w-100 mb-3">
                                        <h6 class="text-muted mb-1 small">Match Score</h6>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: <?php echo rand(60, 98); ?>%"></div>
                                        </div>
                                    </div>
                                    <a href="/recruiter/talent/<?php echo $talent['id']; ?>" class="btn btn-outline-primary w-100 mb-2">View Profile</a>
                                    <button class="btn btn-primary w-100">Message</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.talent-card:hover {
    box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    transform: translateY(-2px);
}
.transition-all { transition: all 0.3s ease; }
.talent-snippet { font-size: 0.95rem; line-height: 1.5; }
</style>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
