<?php ob_start(); ?>

<div class="container py-4">
    <div class="row">
        <!-- Sidebar Conversations List -->
        <div class="col-md-4 mb-4 mb-md-0">
            <div class="card border-0 shadow-sm h-100" style="min-height: 600px;">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Messages</h5>
                    <button class="btn btn-sm btn-light rounded-circle"><i class="fa-solid fa-pen-to-square"></i></button>
                </div>
                <div class="card-body p-0">
                    <div class="p-3 border-bottom d-flex align-items-center cursor-pointer bg-light">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px;">
                            JD
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 fw-bold text-dark">Jane Doe</h6>
                                <small class="text-primary fw-semibold">10:42 AM</small>
                            </div>
                            <p class="mb-0 text-muted small text-truncate" style="max-width: 200px;">Thanks for applying to the position...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100" style="min-height: 600px;">
                <div class="card-header bg-white border-bottom p-3 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                        JD
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">Jane Doe</h6>
                        <small class="text-muted">TechCorp • Regarding Senior PHP Developer role</small>
                    </div>
                </div>
                
                <div class="card-body bg-light overflow-auto p-4 d-flex flex-column gap-3" style="max-height: 450px;">
                    <!-- Receiver Message -->
                    <div class="d-flex w-75">
                        <div class="bg-white p-3 rounded-3 shadow-sm border">
                            <p class="mb-1 text-dark">Hi there! Thanks for applying. We loved your portfolio. Are you available for a quick chat tomorrow?</p>
                            <small class="text-muted">10:42 AM</small>
                        </div>
                    </div>
                    
                    <!-- Sender Message -->
                    <div class="d-flex w-75 ms-auto justify-content-end">
                        <div class="bg-primary text-white p-3 rounded-3 shadow-sm">
                            <p class="mb-1">Hello Jane! Thank you so much. Yes, I'm available tomorrow afternoon anytime after 2 PM EST.</p>
                            <small class="text-white-50">11:05 AM</small>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-white border-top p-3">
                    <form class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-light rounded-circle text-muted"><i class="fa-solid fa-paperclip"></i></button>
                        <input type="text" class="form-control rounded-pill bg-light border-0 px-4" placeholder="Type a message...">
                        <button type="submit" class="btn btn-primary rounded-circle"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.cursor-pointer { cursor: pointer; }
</style>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
