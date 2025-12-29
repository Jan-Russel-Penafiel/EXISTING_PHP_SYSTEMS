<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $seats_available = $_POST['seats_available'];

    $stmt = $conn->prepare("INSERT INTO events (title, description, date, seats_available) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $title, $description, $date, $seats_available);

    if ($stmt->execute()) {
        $message = "Event added successfully!";
        $status = "success";
    } else {
        $message = "Error: " . $stmt->error;
        $status = "error";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* ... existing styles ... */
        
        /* Add these new styles */
        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .input-shine:hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                120deg,
                transparent,
                rgba(255, 255, 255, 0.4),
                transparent
            );
            animation: shine 1.5s;
        }
        
        @keyframes shine {
            100% { left: 100%; }
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-100 via-purple-50 to-pink-100 flex items-center justify-center min-h-screen p-6">
    <div class="glass-effect card-hover rounded-3xl p-10 max-w-xl w-full" 
         data-aos="fade-up" 
         data-aos-duration="1000">
        
        <div class="flex flex-col items-center justify-center mb-10">
            <div class="float-animation bg-white/30 p-6 rounded-full mb-6">
                <i class="fas fa-calendar-plus text-blue-600 text-5xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600">
                Add New Event
            </h1>
            <p class="text-gray-600 mt-3 text-center text-lg">Create an unforgettable experience</p>
        </div>

        <?php if (isset($message)): ?>
            <div class="mb-4 p-4 rounded <?= $status === 'success' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'; ?>">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-8">
            <div class="input-group space-y-2 group relative">
                <label for="title" class="block text-sm font-semibold text-gray-700 transition-colors duration-200">
                    <i class="fas fa-heading mr-2"></i>Event Title
                </label>
                <input type="text" name="title" id="title" 
                    class="w-full px-6 py-4 border-2 border-gray-200/50 rounded-2xl shadow-sm 
                           focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent 
                           hover:border-blue-300 transition-all duration-200 input-shine
                           bg-white/50 backdrop-blur-sm"
                    placeholder="Enter a captivating title" required>
            </div>

            <div class="input-group space-y-2 relative">
                <label for="description" class="block text-sm font-semibold text-gray-700 transition-colors duration-200">
                    <i class="fas fa-align-left mr-2"></i>Event Description
                </label>
                <textarea name="description" id="description" rows="4"
                    class="w-full px-6 py-4 border-2 border-gray-200/50 rounded-2xl shadow-sm 
                           focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent 
                           hover:border-blue-300 transition-all duration-200 input-shine
                           bg-white/50 backdrop-blur-sm custom-scrollbar resize-none"
                    placeholder="Describe your amazing event" required></textarea>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="input-group space-y-2">
                    <label for="date" class="block text-sm font-semibold text-gray-700 transition-colors duration-200">
                        <i class="fas fa-calendar mr-2"></i>Event Date
                    </label>
                    <input type="date" name="date" id="date" 
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm 
                               focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent 
                               hover:border-blue-300 transition-all duration-200"
                        required>
                </div>

                <div class="input-group space-y-2">
                    <label for="seats_available" class="block text-sm font-semibold text-gray-700 transition-colors duration-200">
                        <i class="fas fa-chair mr-2"></i>Seats
                    </label>
                    <input type="number" name="seats_available" id="seats_available" min="1"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl shadow-sm 
                               focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent 
                               hover:border-blue-300 transition-all duration-200"
                        placeholder="Available seats" required>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 text-white py-5 px-6 rounded-2xl
                       shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 
                       focus:ring-blue-400 focus:ring-offset-2 transition-all duration-300 
                       transform hover:-translate-y-1 hover:scale-[1.02] flex items-center justify-center space-x-3">
                <i class="fas fa-plus-circle text-xl"></i>
                <span class="font-semibold text-lg">Create Event</span>
            </button>
        </form>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800
        });

        // Add floating effect to inputs on focus
        document.querySelectorAll('input, textarea').forEach(element => {
            element.addEventListener('focus', () => {
                element.closest('.input-group').querySelector('label').style.color = '#3b82f6';
            });
            element.addEventListener('blur', () => {
                element.closest('.input-group').querySelector('label').style.color = '#374151';
            });
        });

        // Show toast notification after form submission
        <?php if (isset($message)): ?>
            Toastify({
                text: "<?= htmlspecialchars($message) ?>",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "<?= $status === 'success' ? '#10B981' : '#EF4444' ?>",
                stopOnFocus: true,
            }).showToast();
        <?php endif; ?>

        // Add subtle hover animation to inputs
        document.querySelectorAll('input, textarea').forEach(element => {
            element.addEventListener('mouseenter', () => {
                element.style.transform = 'scale(1.01)';
            });
            element.addEventListener('mouseleave', () => {
                element.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>
