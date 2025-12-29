<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM events");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --text-primary: #1f2937;
            --text-secondary: #4b5563;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --background-color: #f0f4f8;
        }

        body {
            background-color: var(--background-color);
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            color: var(--text-primary);
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 3rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
            border-radius: 0 0 50px 50px;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            opacity: 0.4;
        }

        .header-title {
            font-size: 3rem;
            font-weight: 800;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            animation: fadeInDown 1s;
        }

        .card {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            animation: fadeIn 0.6s;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card-body {
            padding: 2rem;
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 0.5rem;
        }

        .event-info {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
            padding: 1.2rem;
            border-radius: 15px;
            margin: 1.5rem 0;
            border-left: 4px solid var(--accent-color);
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
            color: var(--text-secondary);
        }

        .info-item i {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--accent-color);
            color: white;
            border-radius: 50%;
            margin-right: 1rem;
            font-size: 0.8rem;
        }

        .btn-book {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            border: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }

        .btn-book::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: -100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }

        .btn-book:hover::after {
            left: 100%;
        }

        .fully-booked {
            background: linear-gradient(to right, #fee2e2, #fecaca);
            color: var(--danger-color);
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            text-align: center;
            border-left: 4px solid var(--danger-color);
            animation: pulse 2s infinite;
        }

        .seats-available {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--success-color);
        }

        .filters-section {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.8; }
            100% { opacity: 1; }
        }

        .loading-skeleton {
            animation: loading 1.5s infinite;
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container">
            <h1 class="header-title text-center text-white mb-3">Upcoming Events</h1>
            <p class="text-center text-white opacity-90 mb-0">Discover and book amazing events</p>
        </div>
    </div>

    <div class="container">
        <div class="filters-section mb-4">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Search events...">
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option>Sort by date</option>
                        <option>Sort by availability</option>
                        <option>Sort by name</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-outline-primary me-2">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <button class="btn btn-outline-secondary">
                            <i class="fas fa-sync-alt"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php while ($event = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= htmlspecialchars($event['title']); ?>
                            </h5>
                            <p class="card-text text-secondary">
                                <?= htmlspecialchars($event['description']); ?>
                            </p>
                            <div class="event-info">
                                <div class="info-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?= htmlspecialchars($event['date']); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-clock"></i>
                                    <span>2 hours duration</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-chair"></i>
                                    <span class="seats-available">
                                        <?= htmlspecialchars($event['seats_available']); ?> seats remaining
                                    </span>
                                </div>
                            </div>
                            <?php if ($event['seats_available'] > 0): ?>
                                <form method="POST" action="book_event.php">
                                    <input type="hidden" name="event_id" value="<?= $event['id']; ?>">
                                    <button class="btn btn-book w-100">
                                        <i class="fas fa-ticket-alt me-2"></i>Book Now
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="fully-booked">
                                    <i class="fas fa-clock me-2"></i>Fully Booked
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js"></script>
</body>
</html>
