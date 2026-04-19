<?php ob_start(); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Job Seeker'); ?>!</h2>
        <a href="/jobseeker/jobs" class="btn btn-primary"><i class="fa-solid fa-search me-2"></i>Find Work</a>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Applications Sent</h6>
                        <div class="text-primary bg-primary bg-opacity-10 p-2 rounded"><i class="fa-solid fa-paper-plane"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0"><?php echo $applicationsCount; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Interviews</h6>
                        <div class="text-info bg-info bg-opacity-10 p-2 rounded"><i class="fa-solid fa-comments"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0">0</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Saved Jobs</h6>
                        <div class="text-warning bg-warning bg-opacity-10 p-2 rounded"><i class="fa-solid fa-heart"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0"><?php echo $savedJobsCount; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-subtitle text-muted fw-semibold">Profile Views</h6>
                        <div class="text-success bg-success bg-opacity-10 p-2 rounded"><i class="fa-solid fa-eye"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0">0</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Applications</h5>
                    <a href="/jobseeker/applications" class="text-primary text-decoration-none fw-semibold">View All</a>
                </div>
                <div class="card-body">
                    <?php if(empty($recentApplications)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fa-regular fa-paper-plane fa-3x mb-3 text-light"></i>
                            <p>You haven't applied to any jobs yet.</p>
                            <a href="/jobseeker/jobs" class="btn btn-outline-primary mt-2">Start Browsing</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Status</th>
                                        <th>Applied Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recentApplications as $app): ?>
                                    <tr>
                                        <td><a href="#" class="fw-semibold text-dark text-decoration-none hover-primary"><?php echo htmlspecialchars($app['title']); ?></a></td>
                                        <td class="text-muted"><i class="fa-solid fa-building me-2"></i><?php echo htmlspecialchars($app['company_name']); ?></td>
                                        <td>
                                            <?php 
                                            $badgeClass = 'bg-secondary';
                                            if ($app['status'] == 'offered') $badgeClass = 'bg-success';
                                            if ($app['status'] == 'rejected') $badgeClass = 'bg-danger';
                                            if ($app['status'] == 'interview') $badgeClass = 'bg-primary';
                                            if ($app['status'] == 'shortlisted') $badgeClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?> bg-opacity-10 text-<?php echo str_replace('bg-', '', str_replace(' text-dark', '', $badgeClass)); ?> rounded-pill px-3 py-2">
                                                <?php echo ucfirst($app['status']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Recommended for you</h5>
                    <p class="text-muted mb-0 small">Based on your profile skills</p>
                </div>
                <div class="card-body text-center py-5">
                    <div class="text-muted">
                        <i class="fa-solid fa-wand-magic-sparkles fa-3x mb-3 text-light"></i>
                        <p>Complete your profile to get personalized job recommendations.</p>
                        <a href="/profile" class="btn btn-outline-primary mt-2">Update Profile</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Profile Completion</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <h2 class="fw-bold mb-0 text-primary">35%</h2>
                        <span class="text-muted small">Intermediate</span>
                    </div>
                    <div class="progress mb-4" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 35%" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <h6 class="fw-semibold mb-3">Tasks to complete:</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 border-0 d-flex align-items-center">
                            <i class="fa-regular fa-circle-check text-success me-3"></i> 
                            <span class="text-decoration-line-through text-muted">Create Account</span>
                        </li>
                        <li class="list-group-item px-0 border-0 d-flex align-items-center">
                            <i class="fa-regular fa-circle me-3 text-muted"></i> 
                            <a href="/profile" class="text-dark text-decoration-none hover-primary">Upload Resume</a>
                        </li>
                        <li class="list-group-item px-0 border-0 d-flex align-items-center">
                            <i class="fa-regular fa-circle me-3 text-muted"></i> 
                            <a href="/profile" class="text-dark text-decoration-none hover-primary">Add Skills</a>
                        </li>
                        <li class="list-group-item px-0 border-0 d-flex align-items-center">
                            <i class="fa-regular fa-circle me-3 text-muted"></i> 
                            <a href="/profile" class="text-dark text-decoration-none hover-primary">Add Work Experience</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
