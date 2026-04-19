<?php ob_start(); 
use HassenNtehah\JobBoard\Helpers\SessionHelper;
?>

<div class="bg-light py-4 border-bottom">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/jobseeker/jobs" class="text-decoration-none">Find Jobs</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none"><?php echo htmlspecialchars($job['company_name']); ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($job['title']); ?></li>
            </ol>
        </nav>

        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-4">
                    <div class="bg-white rounded p-4 shadow-sm text-center d-none d-md-block" style="width: 100px; height: 100px;">
                        <i class="fa-solid fa-building fa-3x text-secondary mt-1"></i>
                    </div>
                    <div>
                        <h1 class="fw-bold mb-2"><?php echo htmlspecialchars($job['title']); ?></h1>
                        <h5 class="text-primary mb-3"><?php echo htmlspecialchars($job['company_name']); ?></h5>
                        <div class="d-flex flex-wrap gap-3 text-secondary">
                            <span><i class="fa-solid fa-location-dot me-2"></i><?php echo ucfirst($job['location_type']); ?> <?php if($job['location']) echo " (" . htmlspecialchars($job['location']) . ")"; ?></span>
                            <span><i class="fa-solid fa-briefcase me-2"></i><?php echo ucfirst($job['job_type']); ?></span>
                            <span><i class="fa-solid fa-clock me-2"></i>Posted <?php echo date('M d, Y', strtotime($job['created_at'])); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <?php if (SessionHelper::isLoggedIn() && SessionHelper::getUserRole() === 'jobseeker'): ?>
                        <button onclick="toggleSave(<?php echo $job['id']; ?>, this)" class="btn btn-outline-primary btn-lg px-4 toggle-save-btn">
                            <i class="fa-<?php echo $isSaved ? 'solid' : 'regular'; ?> fa-heart me-2"></i><?php echo $isSaved ? 'Saved' : 'Save'; ?>
                        </button>
                    <?php endif; ?>
                    <?php if (SessionHelper::getUserRole() === 'jobseeker'): ?>
                        <button type="button" class="btn btn-primary btn-lg px-5" data-bs-toggle="modal" data-bs-target="#applyModal">Apply Now</button>
                    <?php else: ?>
                        <a href="/auth/choose-role" class="btn btn-primary btn-lg px-5">Login to Apply</a>
                    <?php endif; ?>
                </div>
                <?php if($job['salary_min']): ?>
                    <h4 class="mt-3 fw-bold text-success">
                        MAD <?php echo number_format($job['salary_min']); ?> - MAD <?php echo number_format($job['salary_max']); ?> <small class="text-muted fw-normal fs-6">/ year</small>
                    </h4>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 border-bottom pb-3">Job Description</h4>
                    
                    <div class="job-description text-secondary" style="line-height: 1.8; font-size: 1.05rem;">
                        <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                    </div>
                    
                    <?php if(!empty($job['requirements'])): ?>
                    <h4 class="fw-bold mb-4 mt-5 border-bottom pb-3">Requirements</h4>
                    <div class="job-description text-secondary" style="line-height: 1.8; font-size: 1.05rem;">
                        <?php echo nl2br(htmlspecialchars($job['requirements'])); ?>
                    </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Job Overview</h5>
                    
                    <ul class="list-unstyled mb-4">
                        <li class="d-flex mb-3">
                            <i class="fa-solid fa-calendar text-primary mt-1 me-3 w-20px text-center"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Date Posted</h6>
                                <span class="text-muted"><?php echo date('M d, Y', strtotime($job['created_at'])); ?></span>
                            </div>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="fa-solid fa-location-dot text-primary mt-1 me-3 w-20px text-center"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Location</h6>
                                <span class="text-muted"><?php echo ucfirst($job['location_type']); ?> <?php if($job['location']) echo " (" . htmlspecialchars($job['location']) . ")"; ?></span>
                            </div>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="fa-solid fa-briefcase text-primary mt-1 me-3 w-20px text-center"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Job Type</h6>
                                <span class="text-muted"><?php echo ucfirst($job['job_type']); ?></span>
                            </div>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="fa-solid fa-star text-primary mt-1 me-3 w-20px text-center"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Experience Level</h6>
                                <span class="text-muted"><?php echo ucfirst($job['experience_level']); ?></span>
                            </div>
                        </li>
                        <?php if($job['salary_min']): ?>
                        <li class="d-flex mb-3">
                            <i class="fa-solid fa-money-bill-wave text-primary mt-1 me-3 w-20px text-center"></i>
                            <div>
                                <h6 class="mb-0 fw-semibold">Salary Range</h6>
                                <span class="text-muted">MAD <?php echo number_format($job['salary_min']); ?> - MAD <?php echo number_format($job['salary_max']); ?></span>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <hr class="my-4">
                    
                    <h5 class="fw-bold mb-3">About the Company</h5>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded p-2 me-3">
                            <i class="fa-solid fa-building fa-2x text-secondary"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-semibold"><?php echo htmlspecialchars($job['company_name']); ?></h6>
                            <a href="#" class="text-primary text-decoration-none small">View Company Profile</a>
                        </div>
                    </div>
                    <p class="text-muted small mb-0">
                        <?php echo htmlspecialchars($job['company_desc'] ?? 'A great company to work for.'); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Apply Modal -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold fs-4" id="applyModalLabel">Apply for <?php echo htmlspecialchars($job['title']); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/jobseeker/apply" method="POST" enctype="multipart/form-data">
          <div class="modal-body py-4">
            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
            
            <div class="mb-4">
                <label class="form-label fw-semibold">Resume <span class="text-danger">*</span></label>
                <div class="border rounded p-4 text-center bg-light border-dashed">
                    <i class="fa-solid fa-cloud-arrow-up fa-2x text-muted mb-2"></i>
                    <p class="mb-2">Drag and drop your resume here, or click to browse.</p>
                    <input type="file" name="resume" class="form-control d-none" id="resumeUpload">
                    <label for="resumeUpload" class="btn btn-outline-primary btn-sm">Browse Files</label>
                    <div class="form-text mt-2">Accepted formats: PDF, DOCX (Max 5MB)</div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Cover Letter</label>
                <textarea name="cover_letter" class="form-control" rows="5" placeholder="Why are you a good fit for this role?"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Expected Salary (MAD) - Optional</label>
                <input type="number" name="expected_salary" class="form-control" placeholder="e.g. 12000">
            </div>

          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4">Submit Application</button>
          </div>
      </form>
    </div>
  </div>
</div>

<style>
.w-20px { width: 20px; }
.border-dashed { border-style: dashed !important; border-width: 2px !important; }
</style>

<script>
function toggleSave(jobId, btnElement) {
    const icon = btnElement.querySelector('i');
    const originalText = btnElement.innerText;
    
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
                btnElement.innerHTML = `<i class="fa-solid fa-heart me-2"></i>Saved`;
            } else {
                icon.classList.remove('fa-solid');
                icon.classList.add('fa-regular');
                btnElement.innerHTML = `<i class="fa-regular fa-heart me-2"></i>Save`;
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
