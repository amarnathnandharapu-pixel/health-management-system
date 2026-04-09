<?php
include 'includes/db.php';
include 'includes/navbar.php';
?>

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Welcome to HealthCare HMS</h1>
        <p class="lead">Your health, our priority - Comprehensive healthcare management system</p>
        <?php if (!isLoggedIn()): ?>
            <a href="pages/register.php" class="btn btn-light btn-lg">Get Started</a>
            <a href="pages/login.php" class="btn btn-outline-light btn-lg">Login</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <div class="row mb-5">
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Easy Appointment</h5>
                    <p class="card-text">Book appointments with top doctors easily online</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-file-medical fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Digital Records</h5>
                    <p class="card-text">Access your medical records anytime, anywhere</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Expert Doctors</h5>
                    <p class="card-text">Consult with experienced medical professionals</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-6">
            <h2>Why Choose Us?</h2>
            <p>We provide comprehensive healthcare solutions with modern technology and compassionate care.</p>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-success"></i> 24/7 Emergency Support</li>
                <li><i class="fas fa-check-circle text-success"></i> Online Prescriptions</li>
                <li><i class="fas fa-check-circle text-success"></i> Secure Health Records</li>
                <li><i class="fas fa-check-circle text-success"></i> Home Sample Collection</li>
            </ul>
        </div>
        <div class="col-md-6">
            <img src="https://via.placeholder.com/500x300" alt="Healthcare" class="img-fluid rounded">
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>