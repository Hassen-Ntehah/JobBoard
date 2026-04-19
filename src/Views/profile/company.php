<?php ob_start(); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-4">Company Profile</h2>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <form action="/profile/company/update" method="POST" enctype="multipart/form-data">
                        
                        <div class="d-flex align-items-center mb-5 pb-4 border-bottom">
                            <?php if(!empty($company['logo'])): ?>
                                <img src="<?php echo htmlspecialchars($company['logo']); ?>" class="rounded bg-light me-4" style="width: 100px; height: 100px; object-fit: contain;">
                            <?php else: ?>
                                <div class="bg-light text-secondary rounded me-4 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                    <i class="fa-solid fa-building fa-2x"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h5 class="fw-bold mb-2">Company Logo</h5>
                                <div class="d-flex gap-2">
                                    <label for="logoUpload" class="btn btn-outline-primary btn-sm">Upload Logo</label>
                                    <input type="file" name="logo" id="logoUpload" class="d-none" accept="image/*">
                                </div>
                                <div class="form-text mt-1">For best results, use a square image.</div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-4">Basic Information</h5>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($company['name'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">About the Company</label>
                            <textarea name="description" class="form-control" rows="6" placeholder="Describe your company's mission, culture, and what you do..."><?php echo htmlspecialchars($company['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Industry</label>
                                <select name="industry" class="form-select">
                                    <?php 
                                    $industries = ['Technology', 'Healthcare', 'Finance', 'Education', 'Manufacturing', 'Retail', 'Media', 'Other'];
                                    foreach($industries as $ind) {
                                        $selected = ($company['industry'] ?? '') === $ind ? 'selected' : '';
                                        echo "<option value=\"$ind\" $selected>$ind</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Company Size</label>
                                <select name="company_size" class="form-select">
                                    <?php 
                                    $sizes = ['1-10', '11-50', '51-200', '201-500', '500+'];
                                    foreach($sizes as $sz) {
                                        $selected = ($company['company_size'] ?? '') === $sz ? 'selected' : '';
                                        echo "<option value=\"$sz\" $selected>$sz</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Headquarters Location</label>
                                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($company['location'] ?? ''); ?>" placeholder="e.g. San Francisco, CA">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Founded Year</label>
                                <input type="number" name="founded_year" class="form-control" value="<?php echo htmlspecialchars($company['founded_year'] ?? ''); ?>" placeholder="e.g. 2010">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Website URL</label>
                            <input type="url" name="website" class="form-control" value="<?php echo htmlspecialchars($company['website'] ?? ''); ?>" placeholder="https://yourcompany.com">
                        </div>

                        <div class="d-flex justify-content-end gap-3 mt-5 border-top pt-4">
                            <a href="/recruiter/dashboard" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-5">Save Company Details</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
