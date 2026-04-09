<?php
// Include database connection if not already included
if (!isset($conn)) {
    include_once 'includes/db.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-hospital-user"></i> HealthCare HMS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages/services.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages/contact.php">Contact</a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <?php if (getUserRole() == 'patient'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="pages/patient_dashboard.php">
                                <i class="fas fa-user"></i> Dashboard
                            </a>
                        </li>
                    <?php elseif (getUserRole() == 'doctor'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="pages/doctor_dashboard.php">
                                <i class="fas fa-user-md"></i> Dashboard
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>