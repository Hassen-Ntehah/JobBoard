<?php ob_start(); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-4">My Profile</h2>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <form action="/profile/update" method="POST" enctype="multipart/form-data">
                        
                        <div class="d-flex align-items-center mb-5 pb-4 border-bottom">
                            <?php if(!empty($user['avatar'])): ?>
                                <img src="<?php echo htmlspecialchars($user['avatar']); ?>" class="rounded-circle me-4" style="width: 100px; height: 100px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-4 d-flex align-items-center justify-content-center fw-bold fs-1" style="width: 100px; height: 100px;">
                                    <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h5 class="fw-bold mb-2">Profile Picture</h5>
                                <div class="d-flex gap-2">
                                    <label for="avatarUpload" class="btn btn-outline-primary btn-sm">Change Picture</label>
                                    <input type="file" name="avatar" id="avatarUpload" class="d-none" accept="image/*">
                                    <button type="button" class="btn btn-light btn-sm text-danger">Remove</button>
                                </div>
                                <div class="form-text mt-1">JPG, GIF or PNG. Max size of 2MB.</div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-4">Personal Information</h5>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">First Name</label>
                                <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Last Name</label>
                                <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Location</label>
                                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>" placeholder="e.g. San Francisco, CA">
                            </div>
                        </div>

                        <h5 class="fw-bold mb-4 mt-5">Professional Details</h5>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Professional Bio</label>
                            <textarea name="bio" class="form-control" rows="5" placeholder="Tell recruiters about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="form-control" value="<?php echo htmlspecialchars($user['linkedin_url'] ?? ''); ?>" placeholder="https://linkedin.com/in/username">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Portfolio / Website URL</label>
                                <input type="url" name="portfolio_url" class="form-control" value="<?php echo htmlspecialchars($user['portfolio_url'] ?? ''); ?>" placeholder="https://yourwebsite.com">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3 mt-5 border-top pt-4">
                            <a href="/dashboard" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-5">Save Changes</button>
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
