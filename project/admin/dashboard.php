<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$conn = connectDB();

// Get statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM appointments WHERE status = 'pending') as pending_appointments,
    (SELECT COUNT(*) FROM appointments WHERE status = 'confirmed') as confirmed_appointments,
    (SELECT COUNT(*) FROM users WHERE user_type = 'client') as total_clients,
    (SELECT SUM(amount) FROM payments WHERE payment_status = 'completed') as total_revenue";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Get recent appointments
$appointments_query = "SELECT a.*, u.username, s.name as service_name 
                      FROM appointments a 
                      JOIN users u ON a.client_id = u.id 
                      JOIN services s ON a.service_id = s.id 
                      ORDER BY a.created_at DESC LIMIT 10";
$appointments_result = mysqli_query($conn, $appointments_query);

include '../includes/header.php';
?>

<div class="container mt-5">
    <h2>Admin Dashboard</h2>
    
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Pending Appointments</h5>
                    <h2><?php echo $stats['pending_appointments']; ?></h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Confirmed Appointments</h5>
                    <h2><?php echo $stats['confirmed_appointments']; ?></h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Clients</h5>
                    <h2><?php echo $stats['total_clients']; ?></h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue</h5>
                    <h2>$<?php echo number_format($stats['total_revenue'], 2); ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-5">
        <h3>Recent Appointments</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($appointment = mysqli_fetch_assoc($appointments_result)): ?>
                    <tr>
                        <td><?php echo $appointment['username']; ?></td>
                        <td><?php echo $appointment['service_name']; ?></td>
                        <td><?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></td>
                        <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                        <td>
                            <span class="badge bg-<?php echo getStatusBadgeClass($appointment['status']); ?>">
                                <?php echo ucfirst($appointment['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="view_appointment.php?id=<?php echo $appointment['id']; ?>" 
                               class="btn btn-sm btn-primary">View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>