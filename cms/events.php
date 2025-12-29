<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch events
$stmt = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
$events = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #722F37;
            --secondary-color: #B8860B;
            --accent-color: #D4AF37;
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('assets/images/church-background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Lato', sans-serif;
        }

        h2, h3, h4, h5 {
            font-family: 'Cinzel', serif;
            color: var(--primary-color);
        }

        .container {
            background: rgba(255, 255, 255, 0.97);
            padding: 2rem;
            border-radius: 15px;
            margin-top: 2rem;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), #8B0000);
            border: none;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #8B0000, var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(114, 47, 55, 0.3);
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
            border: none;
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
        }

        .table th {
            font-family: 'Cinzel', serif;
            font-weight: 600;
            border: none;
        }

        .table td {
            vertical-align: middle;
            border-color: rgba(0, 0, 0, 0.1);
        }

        .btn-warning, .btn-danger {
            padding: 0.5rem 1rem;
            font-weight: 500;
            margin: 0.2rem;
        }

        .alert {
            border-radius: 8px;
            border-left: 4px solid var(--accent-color);
        }

        .cross-decoration {
            text-align: center;
            margin-bottom: 2rem;
        }

        .cross-decoration::before {
            content: '✟';
            font-size: 2rem;
            color: var(--accent-color);
            display: block;
            margin-bottom: 1rem;
        }

        .scripture-quote {
            font-style: italic;
            text-align: center;
            color: #666;
            margin: 1.5rem 0;
            padding: 1rem;
            border-left: 3px solid var(--accent-color);
            background: rgba(216, 175, 55, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-secondary mb-3">
            <i class="fas fa-home me-2"></i>Dashboard
        </a>
        
        <div class="cross-decoration">
            <h2>Church Events</h2>
            <div class="scripture-quote">
                "For where two or three gather in my name, there am I with them." - Matthew 18:20
            </div>
        </div>

        <a href="create_event.php" class="btn btn-primary mb-4">
            <i class="fas fa-plus-circle me-2"></i>Create New Event
        </a>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><i class="fas fa-calendar-alt me-2"></i><?php echo htmlspecialchars($event['title']); ?></td>
                        <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                        <td><i class="fas fa-clock me-2"></i><?php echo htmlspecialchars($event['event_time']); ?></td>
                        <td><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($event['location']); ?></td>
                        <td>
                            <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete_event.php?id=<?php echo $event['id']; ?>" class="btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this event?');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 