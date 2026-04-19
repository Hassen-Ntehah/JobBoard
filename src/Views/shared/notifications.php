<?php ob_start(); ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Notifications</h2>
                <button class="btn btn-sm btn-outline-secondary">Mark all as read</button>
            </div>

            <div class="card border-0 shadow-sm mb-3 notification-card unread cursor-pointer transition-all">
                <div class="card-body p-4 d-flex align-items-start gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="mb-0 fw-bold">Application Status Update</h6>
                            <small class="text-primary fw-semibold">2 hours ago</small>
                        </div>
                        <p class="mb-0 text-secondary">Your application for <span class="fw-semibold text-dark">Senior PHP Developer</span> at TechCorp has been moved to <span class="text-warning fw-semibold">Shortlisted</span>.</p>
                    </div>
                    <div class="ms-3 align-self-center">
                        <div class="bg-primary rounded-circle" style="width: 10px; height: 10px;"></div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3 notification-card cursor-pointer transition-all">
                <div class="card-body p-4 d-flex align-items-start gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="mb-0 fw-bold text-dark">Welcome to JobBoard Pro!</h6>
                            <small class="text-muted">Yesterday</small>
                        </div>
                        <p class="mb-0 text-secondary">Your account has been successfully created. Complete your profile to get better job recommendations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.notification-card {
    border-left: 4px solid transparent !important;
}
.notification-card.unread {
    border-left-color: var(--primary-green) !important;
    background-color: var(--light-green) !important;
}
.notification-card:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
}
.cursor-pointer { cursor: pointer; }
.transition-all { transition: all 0.3s ease; }
</style>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
