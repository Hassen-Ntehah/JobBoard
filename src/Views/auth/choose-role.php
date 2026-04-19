<?php ob_start(); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mb-5">
            <h1 class="display-5 fw-bold">Join as a client or freelancer</h1>
            <p class="lead text-secondary">Sign up today and find your next opportunity.</p>
        </div>
    </div>
    
    <div class="row justify-content-center g-4">
        <div class="col-md-5">
            <label class="w-100 cursor-pointer">
                <input type="radio" name="account_type" value="recruiter" class="d-none peer" id="role-recruiter" onchange="updateButton('recruiter')">
                <div class="card h-100 p-4 border peer-checked-primary transition-all text-center hover-shadow">
                    <div class="card-body">
                        <i class="fa-solid fa-building fa-3x text-primary mb-3"></i>
                        <h4 class="card-title">I'm a Recruiter</h4>
                        <p class="text-secondary">I want to hire top talent for my company.</p>
                    </div>
                </div>
            </label>
        </div>
        
        <div class="col-md-5">
            <label class="w-100 cursor-pointer">
                <input type="radio" name="account_type" value="jobseeker" class="d-none peer" id="role-jobseeker" onchange="updateButton('jobseeker')">
                <div class="card h-100 p-4 border peer-checked-primary transition-all text-center hover-shadow">
                    <div class="card-body">
                        <i class="fa-solid fa-user-tie fa-3x text-primary mb-3"></i>
                        <h4 class="card-title">I'm a Job Seeker</h4>
                        <p class="text-secondary">I want to find a job and apply to openings.</p>
                    </div>
                </div>
            </label>
        </div>
    </div>

    <div class="row justify-content-center mt-5">
        <div class="col-md-10 text-center">
            <a href="/auth/register" id="create-account-btn" class="btn btn-primary btn-lg px-5 disabled">Create Account</a>
            <p class="mt-4">Already have an account? <a href="/auth/login">Log In</a></p>
        </div>
    </div>
</div>

<style>
.cursor-pointer { cursor: pointer; }
input:checked + .card {
    border-color: var(--primary-green) !important;
    background-color: var(--light-green);
    box-shadow: 0 0 0 2px var(--primary-green);
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}
.transition-all { transition: all 0.3s ease; }
</style>

<script>
function updateButton(role) {
    const btn = document.getElementById('create-account-btn');
    btn.classList.remove('disabled');
    btn.href = '/auth/register?role=' + role;
    if(role === 'recruiter') {
        btn.innerText = 'Join as a Recruiter';
    } else {
        btn.innerText = 'Join as a Job Seeker';
    }
}
</script>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>
