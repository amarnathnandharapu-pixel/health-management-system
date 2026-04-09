<?php
include '../includes/db.php';
include '../includes/navbar.php';
?>

<div class="container py-5">
    <h1 class="text-center mb-5">Our Services</h1>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-stethoscope fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">General Consultation</h5>
                    <p class="card-text">Expert general physicians for routine checkups and consultations.</p>
                    <p class="text-primary">Fee: $50</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-heartbeat fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Cardiology</h5>
                    <p class="card-text">Specialized heart care and treatment from expert cardiologists.</p>
                    <p class="text-primary">Fee: $150</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-brain fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Neurology</h5>
                    <p class="card-text">Advanced neurological care and treatment.</p>
                    <p class="text-primary">Fee: $200</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-bone fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Orthopedics</h5>
                    <p class="card-text">Bone and joint care, including surgeries and rehabilitation.</p>
                    <p class="text-primary">Fee: $180</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-flask fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Laboratory Services</h5>
                    <p class="card-text">Complete diagnostic and laboratory testing services.</p>
                    <p class="text-primary">Fee: Varies</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-ambulance fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Emergency Services</h5>
                    <p class="card-text">24/7 emergency care with rapid response team.</p>
                    <p class="text-primary">Available 24/7</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>