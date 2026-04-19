<?php ob_start(); ?>

<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="/recruiter/my-jobs" class="text-decoration-none">My Jobs</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Applicants</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0"><?php echo htmlspecialchars($job['title']); ?> <span class="text-muted fs-4">Pipeline</span></h2>
        </div>
        <a href="/recruiter/my-jobs" class="btn btn-outline-secondary">Back to Jobs</a>
    </div>

    <!-- Kanban Board -->
    <div class="kanban-board d-flex gap-4 overflow-auto pb-4" style="min-height: 70vh;">
        
        <?php 
        $cols = [
            'pending' => ['title' => 'Pending', 'color' => 'bg-secondary'],
            'reviewed' => ['title' => 'Reviewed', 'color' => 'bg-info'],
            'shortlisted' => ['title' => 'Shortlisted', 'color' => 'bg-warning text-dark'],
            'interview' => ['title' => 'Interviewing', 'color' => 'bg-primary'],
            'offered' => ['title' => 'Offered', 'color' => 'bg-success'],
            'hired' => ['title' => 'Hired', 'color' => 'bg-success'],
            'rejected' => ['title' => 'Rejected', 'color' => 'bg-danger']
        ];
        
        foreach($cols as $status => $meta): 
            $count = count($columns[$status] ?? []);
        ?>
        <div class="kanban-column flex-shrink-0" style="width: 320px;">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <h6 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 0.5px; font-size: 0.85rem;">
                    <?php echo $meta['title']; ?> <span class="badge rounded-pill bg-light text-dark ms-1"><?php echo $count; ?></span>
                </h6>
                <div class="rounded-circle <?php echo $meta['color']; ?>" style="width: 10px; height: 10px;"></div>
            </div>
            
            <div class="kanban-cards-container d-flex flex-column gap-3 p-2 bg-light rounded-3" style="min-height: 150px; height: 100%; border: 1px dashed var(--border-gray);">
                
                <?php foreach($columns[$status] ?? [] as $app): ?>
                <div class="card border-0 shadow-sm kanban-card cursor-pointer" data-bs-toggle="modal" data-bs-target="#appModal-<?php echo $app['id']; ?>">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-3">
                            <?php if($app['avatar']): ?>
                                <img src="<?php echo htmlspecialchars($app['avatar']); ?>" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                    <?php echo substr($app['first_name'], 0, 1) . substr($app['last_name'], 0, 1); ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></h6>
                                <small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($app['location'] ?? 'Location N/A'); ?></small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                            <small class="text-muted"><?php echo date('M d', strtotime($app['created_at'])); ?></small>
                            <?php if($app['rating']): ?>
                            <div class="text-warning small">
                                <?php for($i=1; $i<=5; $i++) echo $i <= $app['rating'] ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>'; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</div>

<!-- Application Modals -->
<?php foreach($applicants as $app): ?>
<div class="modal fade" id="appModal-<?php echo $app['id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <div class="d-flex align-items-center">
                    <?php if($app['avatar']): ?>
                        <img src="<?php echo htmlspecialchars($app['avatar']); ?>" class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 50px; height: 50px;">
                            <?php echo substr($app['first_name'], 0, 1) . substr($app['last_name'], 0, 1); ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h4 class="modal-title fw-bold"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></h4>
                        <p class="text-muted mb-0"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($app['location'] ?? 'Location N/A'); ?> • Applied <?php echo date('M d, Y', strtotime($app['created_at'])); ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted mb-1">Current Status</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 text-uppercase" style="letter-spacing: 0.5px;"><?php echo htmlspecialchars($app['status']); ?></span>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted mb-1">Expected Salary</h6>
                        <p class="mb-0 fw-semibold fs-5"><?php echo $app['expected_salary'] ? 'MAD ' . number_format($app['expected_salary']) : '<span class="text-muted fw-normal fst-italic">Not specified</span>'; ?></p>
                    </div>
                </div>

                <h6 class="fw-bold mb-3 border-bottom pb-2">Cover Letter</h6>
                <?php if($app['cover_letter']): ?>
                    <div class="bg-light p-4 rounded-3 text-secondary" style="line-height: 1.6; font-size: 0.95rem;">
                        <?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?>
                    </div>
                <?php else: ?>
                    <div class="bg-light p-4 rounded-3 text-muted fst-italic">
                        No cover letter provided.
                    </div>
                <?php endif; ?>

            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex justify-content-between">
                <div>
                    <?php if($app['resume_path']): ?>
                        <a href="#" class="btn btn-outline-secondary"><i class="fa-solid fa-file-pdf me-2 text-danger"></i>View Resume</a>
                    <?php endif; ?>
                    <a href="/recruiter/talent/<?php echo $app['jobseeker_id']; ?>" class="btn btn-outline-primary ms-2"><i class="fa-regular fa-user me-2"></i>View Full Profile</a>
                </div>
                <div class="d-flex gap-2">
                    <select class="form-select w-auto fw-semibold">
                        <option value="pending" <?php echo $app['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="reviewed" <?php echo $app['status'] === 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                        <option value="interview" <?php echo $app['status'] === 'interview' ? 'selected' : ''; ?>>Interview</option>
                        <option value="offered" <?php echo $app['status'] === 'offered' ? 'selected' : ''; ?>>Offered</option>
                        <option value="rejected" <?php echo $app['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <button class="btn btn-primary">Update Status</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<style>
.kanban-board {
    scrollbar-width: thin;
}
.kanban-board::-webkit-scrollbar {
    height: 8px;
}
.kanban-board::-webkit-scrollbar-thumb {
    background-color: var(--border-gray);
    border-radius: 4px;
}
.kanban-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.kanban-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}
.cursor-pointer { cursor: pointer; }
</style>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
