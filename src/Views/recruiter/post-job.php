<?php ob_start(); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Post a new job</h2>
                <a href="/recruiter/my-jobs" class="btn btn-outline-secondary">Cancel</a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <form action="/recruiter/post-job" method="POST">
                        
                        <!-- Step 1: Basic Details -->
                        <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">1. Job Details</h5>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Job Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Senior Product Designer" required>
                        </div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Job Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="1">Development & IT</option>
                                    <option value="2">Design & Creative</option>
                                    <option value="3">Sales & Marketing</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Experience Level</label>
                                <select name="experience_level" class="form-select">
                                    <option value="entry">Entry Level</option>
                                    <option value="mid">Mid Level</option>
                                    <option value="senior">Senior Level</option>
                                    <option value="lead">Lead / Manager</option>
                                    <option value="executive">Executive</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label fw-semibold">Job Type</label>
                            <div class="d-flex gap-3 flex-wrap">
                                <input type="radio" class="btn-check" name="job_type" id="type_full" value="full-time" checked>
                                <label class="btn btn-outline-primary" for="type_full">Full-Time</label>

                                <input type="radio" class="btn-check" name="job_type" id="type_part" value="part-time">
                                <label class="btn btn-outline-primary" for="type_part">Part-Time</label>

                                <input type="radio" class="btn-check" name="job_type" id="type_contract" value="contract">
                                <label class="btn btn-outline-primary" for="type_contract">Contract</label>
                                
                                <input type="radio" class="btn-check" name="job_type" id="type_freelance" value="freelance">
                                <label class="btn btn-outline-primary" for="type_freelance">Freelance</label>
                            </div>
                        </div>

                        <!-- Step 2: Description -->
                        <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">2. Description</h5>
                        <div class="mb-5">
                            <label class="form-label fw-semibold">Job Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="8" placeholder="Describe the role, responsibilities, and ideal candidate..." required></textarea>
                            <div class="form-text">Make it detailed. HTML tags are allowed for formatting.</div>
                        </div>

                        <!-- Step 3: Location & Salary -->
                        <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">3. Location & Salary</h5>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Location Type</label>
                                <select name="location_type" class="form-select" id="location_type">
                                    <option value="remote">Remote (Anywhere)</option>
                                    <option value="hybrid">Hybrid</option>
                                    <option value="onsite">On-site</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Specific Location</label>
                                <input type="text" name="location" class="form-control" placeholder="e.g. New York, NY">
                            </div>
                        </div>

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Minimum Salary (MAD)</label>
                                <input type="number" name="salary_min" class="form-control" placeholder="e.g. 8000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Maximum Salary (MAD)</label>
                                <input type="number" name="salary_max" class="form-control" placeholder="e.g. 15000">
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                            <div>
                                <select name="status" class="form-select w-auto">
                                    <option value="active">Publish immediately</option>
                                    <option value="draft">Save as draft</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg px-5">Post Job</button>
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
