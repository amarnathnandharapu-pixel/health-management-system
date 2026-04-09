<?php
include '../includes/db.php';

if (!isLoggedIn() || getUserRole() != 'doctor') {
    redirect('login.php');
}

$doctor_id = $_SESSION['user_id'];

// Get today's appointments
$today = date('Y-m-d');
$today_appointments_sql = "SELECT a.*, u.full_name as patient_name, p.blood_group, p.emergency_contact 
                           FROM appointments a 
                           JOIN users u ON a.patient_id = u.id 
                           LEFT JOIN patients_profile p ON u.id = p.user_id 
                           WHERE a.doctor_id = $doctor_id AND a.appointment_date = '$today'
                           ORDER BY a.appointment_time";
$today_appointments = mysqli_query($conn, $today_appointments_sql);

// Get all appointments
$all_appointments_sql = "SELECT a.*, u.full_name as patient_name 
                         FROM appointments a 
                         JOIN users u ON a.patient_id = u.id 
                         WHERE a.doctor_id = $doctor_id 
                         ORDER BY a.appointment_date DESC, a.appointment_time";
$all_appointments = mysqli_query($conn, $all_appointments_sql);

// Get patients
$patients_sql = "SELECT DISTINCT u.id, u.full_name, u.email, u.phone, p.blood_group 
                 FROM users u 
                 JOIN appointments a ON u.id = a.patient_id 
                 LEFT JOIN patients_profile p ON u.id = p.user_id 
                 WHERE a.doctor_id = $doctor_id";
$patients = mysqli_query($conn, $patients_sql);

// Handle appointment status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $appointment_id = sanitize($_POST['appointment_id']);
    $status = sanitize($_POST['status']);
    
    $update_sql = "UPDATE appointments SET status = '$status' WHERE id = '$appointment_id'";
    if (mysqli_query($conn, $update_sql)) {
        $success = "Appointment status updated!";
        header("Refresh:0");
    }
}

// Handle medical record addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_record'])) {
    $patient_id = sanitize($_POST['patient_id']);
    $diagnosis = sanitize($_POST['diagnosis']);
    $prescription = sanitize($_POST['prescription']);
    $notes = sanitize($_POST['notes']);
    
    $record_sql = "INSERT INTO medical_records (patient_id, doctor_id, diagnosis, prescription, notes) 
                   VALUES ('$patient_id', '$doctor_id', '$diagnosis', '$prescription', '$notes')";
    
    if (mysqli_query($conn, $record_sql)) {
        $success = "Medical record added successfully!";
    } else {
        $error = "Failed to add medical record.";
    }
}

include '../includes/navbar.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <i class="fas fa-user-md dashboard-icon"></i>
                <h4>Dr. <?php echo $_SESSION['user_name']; ?></h4>
                <p class="text-muted">Doctor</p>
                <hr>
                <?php
                $profile_sql = "SELECT * FROM doctors_profile WHERE user_id = $doctor_id";
                $profile_result = mysqli_query($conn, $profile_sql);
                $profile = mysqli_fetch_assoc($profile_result);
                ?>
                <p><strong>Specialization:</strong> <?php echo $profile['specialization']; ?></p>
                <p><strong>Experience:</strong> <?php echo $profile['experience_years']; ?> years</p>
            </div>
        </div>
        
        <div class="col-md-9">
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Today's Appointments -->
            <div class="dashboard-card">
                <h4><i class="fas fa-calendar-day"></i> Today's Appointments</h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Patient Name</th>
                                <th>Blood Group</th>
                                <th>Emergency Contact</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($today_appointments)): ?>
                            <tr>
                                <td><?php echo date('h:i A', strtotime($app['appointment_time'])); ?></td>
                                <td><?php echo $app['patient_name']; ?></td>
                                <td><?php echo $app['blood_group'] ?: 'N/A'; ?></td>
                                <td><?php echo $app['emergency_contact'] ?: 'N/A'; ?></td>
                                <td><?php echo $app['symptoms'] ?: 'None'; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $app['status'] == 'pending' ? 'warning' : 
                                            ($app['status'] == 'confirmed' ? 'success' : 
                                            ($app['status'] == 'cancelled' ? 'danger' : 'info')); 
                                    ?>">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="appointment_id" value="<?php echo $app['id']; ?>">
                                        <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $app['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $app['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirm</option>
                                            <option value="completed" <?php echo $app['status'] == 'completed' ? 'selected' : ''; ?>>Complete</option>
                                            <option value="cancelled" <?php echo $app['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancel</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if(mysqli_num_rows($today_appointments) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center">No appointments for today</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- All Appointments -->
            <div class="dashboard-card">
                <h4><i class="fas fa-list"></i> All Appointments</h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($all_appointments)): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($app['appointment_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($app['appointment_time'])); ?></td>
                                <td><?php echo $app['patient_name']; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $app['status'] == 'pending' ? 'warning' : 
                                            ($app['status'] == 'confirmed' ? 'success' : 
                                            ($app['status'] == 'cancelled' ? 'danger' : 'info')); 
                                    ?>">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Add Medical Record -->
            <div class="dashboard-card">
                <h4><i class="fas fa-plus-circle"></i> Add Medical Record</h4>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Select Patient</label>
                            <select name="patient_id" class="form-control" required>
                                <option value="">Choose Patient</option>
                                <?php 
                                mysqli_data_seek($patients, 0);
                                while($patient = mysqli_fetch_assoc($patients)): 
                                ?>
                                <option value="<?php echo $patient['id']; ?>">
                                    <?php echo $patient['full_name']; ?> (<?php echo $patient['email']; ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Diagnosis</label>
                            <textarea name="diagnosis" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Prescription</label>
                            <textarea name="prescription" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="add_record" class="btn btn-primary">Add Medical Record</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>