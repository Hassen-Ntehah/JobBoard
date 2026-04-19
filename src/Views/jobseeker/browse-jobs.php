<?php ob_start(); 
use HassenNtehah\JobBoard\Helpers\SessionHelper;
?>

<div class="container py-4">
<form action="/jobs" method="GET" id="searchForm">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-4">Find your next great opportunity</h2>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-2 d-flex align-items-center">
                    <i class="fa-solid fa-search text-muted ms-3 me-2"></i>
                    <input type="text" name="q" class="form-control border-0 shadow-none fs-5" placeholder="Search by job title, skill, or company" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                    <?php if(!empty($_GET['category'])): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($_GET['category']); ?>">
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary px-4 py-2 ms-2">Search</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Filters Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">Filters</h5>
                    
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Job Type</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="type[]" value="full-time" id="ft" <?php echo in_array('full-time', $_GET['type'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="ft">Full-Time</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="type[]" value="part-time" id="pt" <?php echo in_array('part-time', $_GET['type'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="pt">Part-Time</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="type[]" value="contract" id="ct" <?php echo in_array('contract', $_GET['type'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="ct">Contract</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Experience Level</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="experience[]" value="entry" id="entry" <?php echo in_array('entry', $_GET['experience'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="entry">Entry Level</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="experience[]" value="mid" id="mid" <?php echo in_array('mid', $_GET['experience'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="mid">Mid Level</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="experience[]" value="senior" id="senior" <?php echo in_array('senior', $_GET['experience'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="senior">Senior Level</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold mb-3">Location Type</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="location_type[]" value="remote" id="remote" <?php echo in_array('remote', $_GET['location_type'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="remote">Remote Only</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="location_type[]" value="onsite" id="onsite" <?php echo in_array('onsite', $_GET['location_type'] ?? []) ? 'checked' : ''; ?> onchange="this.form.submit()">
                            <label class="form-check-label" for="onsite">On-site</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Results -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-semibold mb-0"><?php echo count($jobs); ?> jobs found</h5>
                <select class="form-select w-auto border-0 bg-light">
                    <option>Sort by: Newest</option>
                    <option>Sort by: Relevance</option>
                </select>
            </div>

            <?php if(empty($jobs)): ?>
                <div class="card border-0 shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="fa-solid fa-search fa-3x mb-3 text-light"></i>
                        <h4 class="fw-bold">No jobs match your search</h4>
                        <p class="text-muted">Try adjusting your keywords or filters.</p>
                        <a href="/jobseeker/jobs" class="btn btn-outline-primary mt-2">Clear all filters</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach($jobs as $job): ?>
                    <div class="card border-0 shadow-sm job-card transition-all">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-2 d-none d-md-flex align-items-center justify-content-center">
                                    <div class="bg-light rounded p-3 text-center w-100 h-100 d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-building fa-2x text-secondary"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h4 class="fw-bold mb-1"><a href="/jobseeker/job/<?php echo $job['slug']; ?>" class="text-dark text-decoration-none hover-primary"><?php echo htmlspecialchars($job['title']); ?></a></h4>
                                    <p class="text-muted mb-2">
                                        <i class="fa-solid fa-building me-1"></i> <?php echo htmlspecialchars($job['company_name']); ?> • 
                                        <i class="fa-solid fa-location-dot mx-1"></i> <?php echo ucfirst($job['location_type']); ?> 
                                        <?php if($job['location']) echo " (" . htmlspecialchars($job['location']) . ")"; ?> • 
                                        <i class="fa-solid fa-clock mx-1"></i> <?php echo date('M d', strtotime($job['created_at'])); ?>
                                    </p>
                                    
                                    <div class="d-flex gap-2 mb-3">
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-normal"><?php echo ucfirst($job['job_type']); ?></span>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-normal"><?php echo ucfirst($job['experience_level']); ?></span>
                                        <?php if($job['salary_min']): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border-0 px-2 py-1 fw-semibold">
                                                MAD <?php echo number_format($job['salary_min']); ?> - MAD <?php echo number_format($job['salary_max']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <p class="text-secondary mb-0 job-snippet">
                                        <?php echo htmlspecialchars(substr(strip_tags($job['description']), 0, 150)) . '...'; ?>
                                    </p>
                                </div>
                                <div class="col-md-2 d-flex flex-column justify-content-between align-items-end mt-3 mt-md-0">
                                    <?php if(SessionHelper::isLoggedIn() && SessionHelper::getUserRole() === 'jobseeker'): ?>
                                        <?php $isSaved = in_array($job['id'], $savedJobIds ?? []); ?>
                                        <button onclick="toggleSave(<?php echo $job['id']; ?>, this)" class="btn btn-light rounded-circle <?php echo $isSaved ? 'text-primary' : 'text-muted'; ?>" title="Save Job">
                                            <i class="fa-<?php echo $isSaved ? 'solid' : 'regular'; ?> fa-heart"></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-light rounded-circle text-muted" title="Save Job" onclick="window.location.href='/auth/login'"><i class="fa-regular fa-heart"></i></button>
                                    <?php endif; ?>
                                    <a href="/jobseeker/job/<?php echo $job['slug']; ?>" class="btn btn-outline-primary mt-auto w-100">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>
</div>

<style>
.job-card:hover {
    box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    transform: translateY(-2px);
}
.transition-all { transition: all 0.3s ease; }
.job-snippet { font-size: 0.95rem; line-height: 1.5; }
</style>

<script>
function toggleSave(jobId, btnElement) {
    const icon = btnElement.querySelector('i');
    
    fetch(`/jobseeker/job/${jobId}/toggle-save`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            if(data.saved) {
                icon.classList.remove('fa-regular');
                icon.classList.add('fa-solid');
                btnElement.classList.remove('text-muted');
                btnElement.classList.add('text-primary');
            } else {
                icon.classList.remove('fa-solid');
                icon.classList.add('fa-regular');
                btnElement.classList.remove('text-primary');
                btnElement.classList.add('text-muted');
            }
        }
    })
    .catch(error => console.error('Error toggling save:', error));
}
</script>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
