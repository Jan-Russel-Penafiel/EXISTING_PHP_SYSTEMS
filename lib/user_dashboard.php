<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Redirect to login page if not authenticated
    header("Location: users_login.php");
    exit;
}

// Fetch user data from the session (if needed)
$user_id = $_SESSION['user_id'];
$email = $_SESSION['email'];

// Add database connection and fetch borrowing history
require_once 'config.php'; // Add database connection

// Fetch borrowing history for the user
$stmt = $pdo->prepare("
    SELECT b.title as book_title, 
           bh.id as borrow_id, 
           bh.borrow_date, 
           bh.return_date,
           bh.late_fee 
    FROM borrow_records bh
    JOIN books b ON b.id = bh.book_id
    WHERE bh.user_id = ?
    ORDER BY bh.borrow_date DESC
");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-blue: #00f3ff;
            --neon-pink: #ff00ff;
            --neon-purple: #bc13fe;
            --neon-green: #0fff50;
            --cyber-black: #0a0a0f;
            --cyber-dark: #1a1a2e;
            --grid-size: 30px;
        }

        body {
            background-color: var(--cyber-black);
            background-image: 
                linear-gradient(rgba(26, 26, 46, 0.2) 1px, transparent 1px),
                linear-gradient(90deg, rgba(26, 26, 46, 0.2) 1px, transparent 1px);
            background-size: var(--grid-size) var(--grid-size);
            color: #fff;
            font-family: 'Share Tech Mono', monospace;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, rgba(26, 26, 46, 0), var(--cyber-black));
            pointer-events: none;
            z-index: -1;
        }

        .navbar {
            background: linear-gradient(90deg, var(--cyber-dark), transparent) !important;
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--neon-blue);
            position: relative;
            overflow: hidden;
        }

        .navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--neon-blue), transparent);
            animation: scanning-line 3s linear infinite;
        }

        @keyframes scanning-line {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .dashboard-stats {
            background: rgba(26, 26, 46, 0.7) !important;
            backdrop-filter: blur(5px);
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dashboard-stats::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 0%,
                rgba(0, 243, 255, 0.1) 50%,
                transparent 100%
            );
            animation: shine 3s infinite;
            pointer-events: none;
        }

        @keyframes shine {
            0% { transform: translateX(-30%) translateY(-30%) rotate(0deg); }
            100% { transform: translateX(30%) translateY(30%) rotate(45deg); }
        }

        .table tbody tr {
            background: rgba(26, 26, 46, 0.6);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .table tbody tr:hover {
            background: rgba(0, 243, 255, 0.1) !important;
            transform: scale(1.01) translateX(10px);
            border-left: 3px solid var(--neon-blue);
        }

        .display-4 {
            color: var(--neon-blue);
            text-shadow: 0 0 10px var(--neon-blue),
                         0 0 20px var(--neon-blue),
                         0 0 30px var(--neon-blue);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { text-shadow: 0 0 10px var(--neon-blue); }
            50% { text-shadow: 0 0 20px var(--neon-blue), 0 0 30px var(--neon-blue); }
            100% { text-shadow: 0 0 10px var(--neon-blue); }
        }

        .btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid var(--neon-blue);
            background: transparent;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(0, 243, 255, 0.2),
                transparent
            );
            transition: 0.5s;
            z-index: -1;
        }

        .btn:hover::before {
            left: 100%;
        }

        .card {
            background: rgba(26, 26, 46, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
        }

        .badge {
            position: relative;
            overflow: hidden;
        }

        .badge.bg-warning {
            background: linear-gradient(45deg, #ff9100, var(--neon-pink)) !important;
            animation: colorShift 3s infinite alternate;
        }

        .badge.bg-success {
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue)) !important;
            animation: colorShift 3s infinite alternate;
        }

        @keyframes colorShift {
            0% { filter: hue-rotate(0deg); }
            100% { filter: hue-rotate(90deg); }
        }

        /* Glitch effect enhancement */
        .card-title::before {
            content: attr(data-text);
            position: absolute;
            left: -2px;
            text-shadow: 2px 0 var(--neon-purple);
            top: 0;
            color: var(--neon-blue);
            background: var(--cyber-dark);
            overflow: hidden;
            animation: noise-anim-2 3s infinite linear alternate-reverse;
        }

        @keyframes noise-anim-2 {
            0% { clip: rect(29px, 9999px, 44px, 0); }
            5% { clip: rect(55px, 9999px, 12px, 0); }
            10% { clip: rect(71px, 9999px, 31px, 0); }
            // ... add more keyframes for smoother animation
        }

        .cyberpunk-card {
            background: linear-gradient(45deg, var(--cyber-dark), var(--cyber-black));
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
        }

        .cyberpunk-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--neon-blue);
        }

        .cyberpunk-card .card-body {
            background: linear-gradient(45deg, var(--cyber-black), var(--cyber-dark));
        }

        .cyber-text {
            color: var(--neon-blue);
            text-shadow: 0 0 10px var(--neon-blue),
                         0 0 20px var(--neon-blue),
                         0 0 30px var(--neon-blue);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { text-shadow: 0 0 10px var(--neon-blue); }
            50% { text-shadow: 0 0 20px var(--neon-blue), 0 0 30px var(--neon-blue); }
            100% { text-shadow: 0 0 10px var(--neon-blue); }
        }

        .cyber-card-body {
            background: linear-gradient(45deg, var(--cyber-dark), var(--cyber-black));
        }

        .table-cyber {
            background: linear-gradient(45deg, var(--cyber-dark), var(--cyber-black));
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
        }

        .table-cyber th,
        .table-cyber td {
            border: 1px solid var(--neon-blue);
        }

        .table-cyber th {
            background: transparent;
            border-bottom: 1px solid var(--neon-blue);
        }

        .table-cyber td {
            background: linear-gradient(45deg, var(--cyber-black), var(--cyber-dark));
        }

        .table-cyber tbody tr {
            background: linear-gradient(45deg, var(--cyber-dark), var(--cyber-black));
        }

        .table-cyber tbody tr:hover {
            background: linear-gradient(45deg, var(--cyber-dark), var(--cyber-black));
        }

        .cyberpunk-card {
            background: rgba(10, 10, 15, 0.9) !important;
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .border-neon {
            border-bottom: 2px solid var(--neon-blue);
        }

        .cyber-text {
            color: var(--neon-blue);
            text-shadow: 0 0 5px var(--neon-blue);
        }

        .btn-cyber {
            color: var(--neon-blue);
            border: 1px solid var(--neon-blue);
            background: transparent;
            text-shadow: 0 0 5px var(--neon-blue);
            transition: all 0.3s ease;
        }

        .btn-cyber:hover {
            background: var(--neon-blue);
            color: var(--cyber-black);
            box-shadow: 0 0 15px var(--neon-blue);
        }

        .table-cyber {
            color: #fff;
        }

        .table-cyber thead {
            background: linear-gradient(90deg, var(--cyber-dark), transparent);
            border-bottom: 2px solid var(--neon-blue);
        }

        .table-cyber thead th {
            color: var(--neon-blue);
            text-shadow: 0 0 5px var(--neon-blue);
            border: none;
        }

        .table-cyber tbody tr {
            background: rgba(26, 26, 46, 0.4);
            border-left: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .table-cyber tbody tr:hover {
            background: rgba(0, 243, 255, 0.1);
            transform: translateX(10px);
            border-left: 2px solid var(--neon-blue);
        }

        .cyber-card-body {
            position: relative;
        }

        .cyber-card-body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, 
                transparent 0%,
                rgba(0, 243, 255, 0.03) 50%,
                transparent 100%
            );
            pointer-events: none;
        }

        /* Enhanced button styles for Return button */
        .btn-outline-success {
            color: var(--neon-green);
            border-color: var(--neon-green);
            background: transparent;
            text-shadow: 0 0 5px var(--neon-green);
        }

        .btn-outline-success:hover {
            background: var(--neon-green);
            color: var(--cyber-black);
            box-shadow: 0 0 15px var(--neon-green);
        }

        /* Update/add to your existing styles */
        .table-responsive {
            overflow-x: hidden;
        }

        .table-cyber {
            color: #fff;
            width: 100%;
            table-layout: fixed;
        }

        .table-cyber td {
            padding: 1rem;
            word-wrap: break-word;
            background: rgba(26, 26, 46, 0.4);
        }

        .table-cyber thead th {
            color: var(--neon-blue);
            text-shadow: 0 0 5px var(--neon-blue);
            border: none;
            padding: 1rem;
            font-weight: 600;
            background: rgba(26, 26, 46, 0.8);
        }

        .badge {
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
        }

        .btn-sm {
            padding: 0.375rem 0.75rem;
        }

        /* Enhance text contrast */
        .table-cyber tbody tr td {
            color: #fff;
            text-shadow: 0 0 1px rgba(255, 255, 255, 0.5);
        }

        /* Make the book title more prominent */
        .table-cyber tbody tr td:first-child {
            font-weight: 500;
            color: var(--neon-blue);
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand">
                <i class="fas fa-book-reader"></i>
                Library System
            </span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="user_dashboard.php"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="books1.php"><i class="fas fa-search"></i> Browse Books</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-light me-3"><i class="fas fa-user"></i> <?= htmlspecialchars($email) ?></span>
                    <a href="user_logout.php" class="btn btn-outline-light">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card dashboard-stats bg-primary text-white shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-book"></i> Total Books Borrowed</h5>
                        <h2 class="display-4"><?= count($history) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-stats bg-warning text-white shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-clock"></i> Currently Borrowed</h5>
                        <h2 class="display-4">
                            <?php 
                            $current = array_filter($history, function($record) {
                                return empty($record['return_date']);
                            });
                            echo count($current);
                            ?>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-stats bg-success text-white shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-peso-sign"></i> Total Late Fees</h5>
                        <h2 class="display-4">₱<?= 
                            number_format(array_sum(array_column($history, 'late_fee')), 2)
                        ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow cyberpunk-card">
            <div class="card-header bg-transparent border-neon d-flex justify-content-between align-items-center py-3">
                <h2 class="h5 mb-0 cyber-text"><i class="fas fa-history"></i> Borrowing History</h2>
                <div class="btn-group">
                    <button class="btn btn-cyber btn-sm me-2" onclick="exportTableToCSV('borrowing_history.csv')">
                        <i class="fas fa-download"></i> Export
                    </button>
                    <button class="btn btn-cyber btn-sm" onclick="printTable()">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>
            <div class="card-body cyber-card-body">
                <div class="table-responsive">
                    <table class="table table-cyber align-middle">
                        <thead>
                            <tr>
                                <th scope="col" style="min-width: 200px"><i class="fas fa-book"></i> Book Title</th>
                                <th scope="col" style="min-width: 120px"><i class="fas fa-calendar-plus"></i> Borrow Date</th>
                                <th scope="col" style="min-width: 120px"><i class="fas fa-calendar-check"></i> Return Date</th>
                                <th scope="col" style="min-width: 100px"><i class="fas fa-peso-sign"></i> Late Fee</th>
                                <th scope="col" style="min-width: 100px">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $record): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($record['book_title']) ?></td>
                                    <td><?= date('M d, Y', strtotime($record['borrow_date'])) ?></td>
                                    <td>
                                        <?php if ($record['return_date']): ?>
                                            <?= date('M d, Y', strtotime($record['return_date'])) ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock"></i> Not Returned
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($record['late_fee'] > 0): ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-circle"></i>
                                                ₱<?= htmlspecialchars($record['late_fee']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> No Fee
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!$record['return_date']): ?>
                                            <form method="POST" action="return_book.php" style="display: inline;">
                                                <input type="hidden" name="borrow_id" value="<?= $record['borrow_id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-undo"></i> Return
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Returned
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function exportTableToCSV(filename) {
            var csv = [];
            var rows = document.querySelectorAll("table tr");
            
            for (var i = 0; i < rows.length; i++) {
                var row = [], cols = rows[i].querySelectorAll("td, th");
                
                for (var j = 0; j < cols.length; j++) 
                    row.push(cols[j].innerText);
                
                csv.push(row.join(","));        
            }

            // Create a link to trigger the download
            var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
            var downloadLink = document.createElement("a");
            downloadLink.download = filename;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
        }

        function printTable() {
            var printContents = document.querySelector(".table-responsive").innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
</body>
</html>
