<?php ob_start(); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">My Applications</h2>
        <a href="/jobseeker/jobs" class="btn btn-outline-primary"><i class="fa-solid fa-search me-2"></i>Find More Jobs</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-tabs px-4 pt-3 border-bottom-0" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold text-dark" type="button" role="tab">All Applications</button>
                </li>
            </ul>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php if(empty($applications)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-regular fa-paper-plane fa-3x mb-3 text-light"></i>
                    <p>You haven't applied to any jobs yet.</p>
                    <a href="/jobseeker/jobs" class="btn btn-primary mt-2">Browse Jobs</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 border-0">Job Details</th>
                                <th class="py-3 border-0">Status</th>
                                <th class="py-3 border-0">Applied Date</th>
                                <th class="pe-4 py-3 border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($applications as $app): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3 d-none d-sm-block text-center" style="width: 48px; height: 48px;">
                                            <i class="fa-solid fa-building text-secondary mt-1"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1"><a href="/jobseeker/job/<?php echo $app['slug']; ?>" class="text-dark text-decoration-none hover-primary fw-bold"><?php echo htmlspecialchars($app['title']); ?></a></h6>
                                            <small class="text-muted"><?php echo htmlspecialchars($app['company_name']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <?php 
                                    $badgeClass = 'bg-secondary';
                                    if ($app['status'] == 'offered') $badgeClass = 'bg-success';
                                    if ($app['status'] == 'rejected') $badgeClass = 'bg-danger';
                                    if ($app['status'] == 'interview') $badgeClass = 'bg-primary';
                                    if ($app['status'] == 'shortlisted') $badgeClass = 'bg-warning text-dark';
                                    if ($app['status'] == 'reviewed') $badgeClass = 'bg-info text-dark';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?> bg-opacity-10 text-<?php echo str_replace('bg-', '', str_replace(' text-dark', '', $badgeClass)); ?> rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-circle text-<?php echo str_replace('bg-', '', str_replace(' text-dark', '', $badgeClass)); ?> me-1" style="font-size: 0.5rem; vertical-align: middle;"></i>
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </td>
                                <td class="py-3 text-muted"><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                <td class="pe-4 py-3 text-end">
                                    <a href="#" class="btn btn-sm btn-outline-secondary">View Details</a>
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
