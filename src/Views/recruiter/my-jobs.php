<?php ob_start(); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">My Jobs</h2>
        <a href="/recruiter/post-job" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Post a Job</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-tabs px-4 pt-3 border-bottom-0" id="jobsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold text-dark" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">All Postings</button>
                </li>
            </ul>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if(empty($jobs)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-folder-open fa-3x mb-3 text-light"></i>
                    <p>No jobs found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 border-0">Job Title</th>
                                <th class="py-3 border-0">Status</th>
                                <th class="py-3 border-0">Applications</th>
                                <th class="py-3 border-0">Views</th>
                                <th class="py-3 border-0">Posted Date</th>
                                <th class="pe-4 py-3 border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($jobs as $job): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <h6 class="mb-1"><a href="/jobseeker/job/<?php echo $job['slug']; ?>" target="_blank" class="text-dark text-decoration-none hover-primary"><?php echo htmlspecialchars($job['title']); ?></a></h6>
                                    <small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i><?php echo ucfirst($job['location_type']); ?></small>
                                </td>
                                <td class="py-3">
                                    <?php if($job['status'] == 'active'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">Active</span>
                                    <?php elseif($job['status'] == 'draft'): ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1">Draft</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1"><?php echo ucfirst($job['status']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3"><span class="fw-semibold"><?php echo $job['applications_count']; ?></span></td>
                                <td class="py-3 text-muted"><?php echo $job['views_count']; ?></td>
                                <td class="py-3 text-muted"><?php echo date('M d, Y', strtotime($job['created_at'])); ?></td>
                                <td class="pe-4 py-3 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="#"><i class="fa-regular fa-pen-to-square me-2 text-muted"></i>Edit Job</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-users me-2 text-muted"></i>View Applicants</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fa-regular fa-circle-xmark me-2"></i>Close Job</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
