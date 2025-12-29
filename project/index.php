<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$conn = connectDB();

// Fetch available services
$services_query = "SELECT * FROM services";
$services_result = mysqli_query($conn, $services_query);

include 'includes/header.php';
?>

<div class="container">
    <div class="jumbotron text-center bg-light p-5 rounded-3">
        <h1 class="display-4">Welcome to Our Appointment System</h1>
        <p class="lead">Book your appointments easily and manage your schedule efficiently.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="auth/register.php" class="btn btn-primary btn-lg me-3">Register Now</a>
            <a href="auth/login.php" class="btn btn-outline-primary btn-lg">Login</a>
        <?php else: ?>
            <a href="appointments/book.php" class="btn btn-primary btn-lg">Book Appointment</a>
        <?php endif; ?>
    </div>

    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Easy Booking</h5>
                    <p class="card-text">Book your appointments online with just a few clicks. Choose your preferred date and time.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Real-time Availability</h5>
                    <p class="card-text">See available time slots instantly and avoid double bookings.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Secure Payments</h5>
                    <p class="card-text">Process payments securely and get instant confirmation.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h2>Our Services</h2>
        <div class="row">
            <?php while ($service = mysqli_fetch_assoc($services_result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $service['name']; ?></h5>
                            <p class="card-text"><?php echo $service['description']; ?></p>
                            <p class="card-text"><strong>Duration:</strong> <?php echo $service['duration']; ?> minutes</p>
                            <p class="card-text"><strong>Price:</strong> $<?php echo number_format($service['price'], 2); ?></p>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="appointments/book.php?service_id=<?php echo $service['id']; ?>" 
                                   class="btn btn-primary">Book Now</a>
                            <?php else: ?>
                                <a href="auth/login.php" class="btn btn-outline-primary">Login to Book</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>