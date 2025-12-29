<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all certificates with member names
$stmt = $conn->query("
    SELECT c.*, m.first_name, m.last_name 
    FROM certificates c 
    JOIN members m ON c.member_id = m.id 
    ORDER BY c.date_issued DESC
");
$certificates = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificates - Church Management System</title>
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

        .container {
            background: rgba(255, 255, 255, 0.97);
            padding: 2rem;
            border-radius: 15px;
            margin-top: 2rem;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: var(--primary-color);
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

        .btn-info, .btn-warning, .btn-danger {
            padding: 0.5rem 1rem;
            margin: 0.2rem;
            border: none;
        }

        .btn-info { background: var(--secondary-color); color: white; }
        .btn-warning { background: var(--accent-color); }
        .btn-danger { background: #8B0000; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn btn-secondary mb-3">
            <i class="fas fa-home me-2"></i>Dashboard
        </a>
        
        <div class="cross-decoration">
            <h2>Certificates Management</h2>
            <div class="scripture-quote">
                "Whatever you do, work at it with all your heart, as working for the Lord." - Colossians 3:23
            </div>
        </div>

        <a href="issue_certificate.php" class="btn btn-primary mb-4">
            <i class="fas fa-certificate me-2"></i>Issue New Certificate
        </a>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <table class="table">
            <thead>
                <tr>
                    <th><i class="fas fa-user me-2"></i>Member Name</th>
                    <th><i class="fas fa-file-alt me-2"></i>Certificate Type</th>
                    <th><i class="fas fa-calendar me-2"></i>Date Issued</th>
                    <th><i class="fas fa-map-marker-alt me-2"></i>Location</th>
                    <th><i class="fas fa-cross me-2"></i>Officiating Clergy</th>
                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($certificates as $cert): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cert['first_name'] . ' ' . $cert['last_name']); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst($cert['certificate_type'])); ?></td>
                        <td><?php echo htmlspecialchars($cert['date_issued']); ?></td>
                        <td><?php echo htmlspecialchars($cert['location']); ?></td>
                        <td><?php echo htmlspecialchars($cert['officiating_clergy']); ?></td>
                        <td>
                            <a href="view_certificate.php?id=<?php echo $cert['id']; ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="edit_certificate.php?id=<?php echo $cert['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete_certificate.php?id=<?php echo $cert['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure you want to delete this certificate?');">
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