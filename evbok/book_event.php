<?php
session_start();
include 'db.php';
include 'send_mail.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$event_id = $_POST['event_id'];

// Fetch user and event details
$user_query = $conn->prepare("SELECT username FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_query->bind_result($username);
$user_query->fetch();
$user_query->close();

$event_query = $conn->prepare("SELECT title, date FROM events WHERE id = ?");
$event_query->bind_param("i", $event_id);
$event_query->execute();
$event_query->bind_result($event_title, $event_date);
$event_query->fetch();
$event_query->close();

// Fetch admin email
$admin_query = $conn->query("SELECT admin_email FROM settings LIMIT 1");
$admin_email = $admin_query->fetch_assoc()['admin_email'];

// Insert booking
$stmt = $conn->prepare("INSERT INTO bookings (user_id, event_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $event_id);

if ($stmt->execute()) {
    // Update available seats
    $conn->query("UPDATE events SET seats_available = seats_available - 1 WHERE id = $event_id");

    // Send email to admin
    $admin_subject = "New Booking for Event: $event_title";
    $admin_body = "A new booking has been made for the event: <b>$event_title</b> on <b>$event_date</b>.<br>User: $username.";
    sendMail($admin_email, $admin_subject, $admin_body);

    // Send confirmation email to user
    $user_subject = "Booking Confirmation for Event: $event_title";
    $user_body = "Hello $username,<br><br>You have successfully booked the event <b>$event_title</b> on <b>$event_date</b>.<br>Thank you for your booking!";
    sendMail($username, $user_subject, $user_body);

    $status = "success";
    $message = "Event booked successfully! A confirmation email has been sent to your email address.";
} else {
    $status = "error";
    $message = "Error: " . $stmt->error;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <!-- Add custom styles -->
    <style>
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-gray-50 to-purple-50 flex items-center justify-center min-h-screen p-4">
    <!-- Add decorative elements -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-blue-100 rounded-full opacity-50"></div>
        <div class="absolute top-1/4 -left-4 w-32 h-32 bg-purple-100 rounded-full opacity-50"></div>
        <div class="absolute bottom-1/4 right-1/4 w-40 h-40 bg-pink-100 rounded-full opacity-50"></div>
    </div>

    <div class="glass-effect shadow-2xl rounded-2xl p-8 max-w-md w-full mx-auto border border-gray-100/50 animate__animated animate__fadeIn">
        <?php if ($status === "success"): ?>
            <div class="text-green-600 text-center animate__animated animate__bounceIn">
                <div class="float-animation">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto mb-6 drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="text-4xl font-bold mb-4 text-gray-800">Booking Confirmed!</h2>
                <p class="mt-2 text-gray-600 leading-relaxed"><?= htmlspecialchars($message); ?></p>
            </div>
            <div class="mt-8 space-y-4 bg-white/50 p-6 rounded-xl border border-gray-100/50 backdrop-blur-sm">
                <p class="flex justify-between items-center group">
                    <span class="font-semibold text-gray-700">Event</span>
                    <span class="text-gray-600 bg-white px-4 py-2 rounded-lg shadow-sm group-hover:shadow-md transition-all duration-300"><?= htmlspecialchars($event_title); ?></span>
                </p>
                <div class="border-t border-gray-100"></div>
                <p class="flex justify-between items-center group">
                    <span class="font-semibold text-gray-700">Date</span>
                    <span class="text-gray-600 bg-white px-4 py-2 rounded-lg shadow-sm group-hover:shadow-md transition-all duration-300"><?= htmlspecialchars($event_date); ?></span>
                </p>
            </div>
        <?php else: ?>
            <div class="text-red-600 text-center animate__animated animate__shakeX">
                <div class="float-animation">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto mb-6 drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="text-4xl font-bold mb-4 text-gray-800">Booking Failed</h2>
                <p class="mt-2 text-gray-600 leading-relaxed"><?= htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>
        <div class="mt-8 animate__animated animate__fadeInUp animate__delay-1s">
            <a href="events.php" 
               class="group block text-center bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold py-4 px-6 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:scale-[1.02] hover:shadow-lg">
                <span class="flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 transform group-hover:translate-x-[-4px] transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Events
                </span>
            </a>
        </div>
    </div>
</body>
</html>
