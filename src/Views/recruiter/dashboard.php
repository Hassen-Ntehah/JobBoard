<?php ob_start(); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Recruiter'); ?>!</h2>
        <a href="/recruiter/post-job" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Post a Job</a>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Active Jobs</h6>
                        <div class="text-success bg-success bg-opacity-10 p-2 rounded"><i class="fa-solid fa-briefcase"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0"><?php echo $activeJobsCount; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Applications</h6>
                        <div class="text-primary bg-primary bg-opacity-10 p-2 rounded"><i class="fa-solid fa-users"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0"><?php echo $applicationsCount; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Interviews</h6>
                        <div class="text-warning bg-warning bg-opacity-10 p-2 rounded"><i class="fa-regular fa-calendar-check"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0">0</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Hired (Month)</h6>
                        <div class="text-info bg-info bg-opacity-10 p-2 rounded"><i class="fa-solid fa-handshake"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0">0</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Postings</h5>
                    <a href="/recruiter/my-jobs" class="text-primary text-decoration-none fw-semibold">View All</a>
                </div>
                <div class="card-body">
                    <?php if(empty($recentJobs)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-folder-open fa-3x mb-3 text-light"></i>
                            <p>You haven't posted any jobs yet.</p>
                            <a href="/recruiter/post-job" class="btn btn-outline-primary mt-2">Create your first job</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Status</th>
                                        <th>Applications</th>
                                        <th>Posted Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recentJobs as $job): ?>
                                    <tr>
                                        <td><a href="#" class="fw-semibold text-dark text-decoration-none hover-primary"><?php echo htmlspecialchars($job['title']); ?></a></td>
                                        <td>
                                            <?php if($job['status'] == 'active'): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Active</span>
                                            <?php elseif($job['status'] == 'draft'): ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">Draft</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2"><?php echo ucfirst($job['status']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="fw-semibold"><?php echo $job['applications_count']; ?></span></td>
                                        <td class="text-muted"><?php echo date('M d, Y', strtotime($job['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="/recruiter/post-job" class="btn btn-light text-start py-3 px-4 rounded-3 d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded me-3"><i class="fa-solid fa-plus"></i></div>
                            <div>
                                <h6 class="mb-0 fw-semibold text-dark">Post a new job</h6>
                                <small class="text-muted">Create a new listing</small>
                            </div>
                        </a>
                        <a href="/recruiter/talent-search" class="btn btn-light text-start py-3 px-4 rounded-3 d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 text-success p-2 rounded me-3"><i class="fa-solid fa-search"></i></div>
                            <div>
                                <h6 class="mb-0 fw-semibold text-dark">Search talent</h6>
                                <small class="text-muted">Browse job seeker profiles</small>
                            </div>
                        </a>
                        <a href="/profile/company" class="btn btn-light text-start py-3 px-4 rounded-3 d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 text-info p-2 rounded me-3"><i class="fa-solid fa-building"></i></div>
                            <div>
                                <h6 class="mb-0 fw-semibold text-dark">Company profile</h6>
                                <small class="text-muted">Update your branding</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
