<?php
include '../includes/db.php';

if (!isLoggedIn() || getUserRole() != 'patient') {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get patient appointments
$appointments_sql = "SELECT a.*, u.full_name as doctor_name, d.specialization 
                     FROM appointments a 
                     JOIN users u ON a.doctor_id = u.id 
                     JOIN doctors_profile d ON u.id = d.user_id 
                     WHERE a.patient_id = $user_id 
                     ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$appointments = mysqli_query($conn, $appointments_sql);

// Get medical records
$records_sql = "SELECT m.*, u.full_name as doctor_name 
                FROM medical_records m 
                JOIN users u ON m.doctor_id = u.id 
                WHERE m.patient_id = $user_id 
                ORDER BY m.record_date DESC";
$records = mysqli_query($conn, $records_sql);

// Get available doctors for appointment booking
$doctors_sql = "SELECT u.id, u.full_name, d.specialization, d.consultation_fee, d.available_days 
                FROM users u 
                JOIN doctors_profile d ON u.id = d.user_id 
                WHERE u.role = 'doctor'";
$doctors = mysqli_query($conn, $doctors_sql);

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    $doctor_id = sanitize($_POST['doctor_id']);
    $appointment_date = sanitize($_POST['appointment_date']);
    $appointment_time = sanitize($_POST['appointment_time']);
    $symptoms = sanitize($_POST['symptoms']);
    
    $book_sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, symptoms) 
                 VALUES ('$user_id', '$doctor_id', '$appointment_date', '$appointment_time', '$symptoms')";
    
    if (mysqli_query($conn, $book_sql)) {
        $success = "Appointment booked successfully!";
        header("Refresh:0");
    } else {
        $error = "Failed to book appointment.";
    }
}

include '../includes/navbar.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <div class="dashboard-card text-center">
                <i class="fas fa-user-circle dashboard-icon"></i>
                <h4><?php echo $_SESSION['user_name']; ?></h4>
                <p class="text-muted">Patient</p>
                <hr>
                <a href="#book-appointment" class="btn btn-sm btn-primary">Book Appointment</a>
            </div>
        </div>
        
        <div class="col-md-9">
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- My Appointments -->
            <div class="dashboard-card">
                <h4><i class="fas fa-calendar-alt"></i> My Appointments</h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($appointments)): ?>
                            <tr>
                                <td>Dr. <?php echo $app['doctor_name']; ?></td>
                                <td><?php echo $app['specialization']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($app['appointment_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($app['appointment_time'])); ?></td>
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
                            <?php if(mysqli_num_rows($appointments) == 0): ?>
                            <tr>
                                <td colspan="5" class="text-center">No appointments found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Book Appointment -->
            <div class="dashboard-card" id="book-appointment">
                <h4><i class="fas fa-plus-circle"></i> Book New Appointment</h4>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Select Doctor</label>
                            <select name="doctor_id" class="form-control" required>
                                <option value="">Choose Doctor</option>
                                <?php while($doc = mysqli_fetch_assoc($doctors)): ?>
                                <option value="<?php echo $doc['id']; ?>">
                                    Dr. <?php echo $doc['full_name']; ?> - <?php echo $doc['specialization']; ?> 
                                    (Fee: $<?php echo $doc['consultation_fee']; ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Date</label>
                            <input type="date" name="appointment_date" class="form-control" id="appointment_date" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Time</label>
                            <input type="time" name="appointment_time" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Symptoms</label>
                            <textarea name="symptoms" class="form-control" rows="3" placeholder="Describe your symptoms..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="book_appointment" class="btn btn-primary">Book Appointment</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Medical Records -->
            <div class="dashboard-card">
                <h4><i class="fas fa-file-medical"></i> Medical Records</h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Doctor</th>
                                <th>Diagnosis</th>
                                <th>Prescription</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($record = mysqli_fetch_assoc($records)): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($record['record_date'])); ?></td>
                                <td>Dr. <?php echo $record['doctor_name']; ?></td>
                                <td><?php echo $record['diagnosis']; ?></td>
                                <td><?php echo $record['prescription']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if(mysqli_num_rows($records) == 0): ?>
                            <tr>
                                <td colspan="4" class="text-center">No medical records found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>