<?php
session_start();

// Check if user is not logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'config.php';

$overdue_books = $pdo->query("
    SELECT br.id, u.name AS user_name, b.title AS book_title, br.borrow_date, 
           DATEDIFF(CURDATE(), br.borrow_date) AS overdue_days, br.late_fee
    FROM borrow_records br
    JOIN users u ON br.user_id = u.id
    JOIN books b ON br.book_id = b.id
    WHERE br.return_date IS NULL AND DATEDIFF(CURDATE(), br.borrow_date) > 14
")->fetchAll(PDO::FETCH_ASSOC);

$total_fees = $pdo->query("
    SELECT SUM(late_fee) AS total_fees
    FROM borrow_records
")->fetchColumn();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Ensure this path is correct

// Function to send mass reminders
function sendMassReminder($pdo) {
    // Get overdue users with their book details
    $overdue_users = $pdo->query("
        SELECT DISTINCT u.email, u.name, 
            GROUP_CONCAT(b.title SEPARATOR ', ') as books,
            MAX(DATEDIFF(CURDATE(), br.borrow_date)) as max_overdue_days,
            SUM(br.late_fee) as total_fees
        FROM borrow_records br
        JOIN users u ON br.user_id = u.id
        JOIN books b ON br.book_id = b.id
        WHERE br.return_date IS NULL AND DATEDIFF(CURDATE(), br.borrow_date) > 14
        GROUP BY u.email, u.name
    ")->fetchAll(PDO::FETCH_ASSOC);

    if (empty($overdue_users)) {
        $_SESSION['message'] = "No overdue books to send reminders for.";
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Updated to Gmail SMTP
        $mail->SMTPAuth = true;
        $mail->Username = 'vmctaccollege@gmail.com';
        $mail->Password = 'tqqs fkkh lbuz jbeg';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Set default sender
        $mail->setFrom('vmctaccollege@gmail.com', 'Library Admin');

        $successCount = 0;
        foreach ($overdue_users as $user) {
            $mail->addAddress($user['email'], $user['name']);

            // Personalized HTML email content
            $mail->isHTML(true);
            $mail->Subject = 'Important: Library Books Overdue Notice';
            $mail->Body = "
                <div style='font-family: Arial, sans-serif; padding: 20px;'>
                    <h2>Dear {$user['name']},</h2>
                    <p>Our records indicate that you have overdue book(s) from our library:</p>
                    <p><strong>Books:</strong> {$user['books']}</p>
                    <p><strong>Maximum Days Overdue:</strong> {$user['max_overdue_days']} days</p>
                    <p><strong>Total Late Fees:</strong> \${$user['total_fees']}</p>
                    <p>Please return these items as soon as possible to avoid additional late fees.</p>
                    <p>If you have already returned these items, please disregard this notice and contact the library.</p>
                    <br>
                    <p>Best regards,<br>Library Administration</p>
                </div>";
            
            $mail->AltBody = "Dear {$user['name']}, you have overdue books: {$user['books']}. Total late fees: \${$user['total_fees']}. Please return them as soon as possible.";

            if ($mail->send()) {
                $successCount++;
            }
            
            $mail->clearAddresses();
        }

        $_SESSION['message'] = "Successfully sent reminders to $successCount users.";
        return true;

    } catch (Exception $e) {
        $_SESSION['error'] = "Error sending reminders: {$mail->ErrorInfo}";
        return false;
    }
}

// Function to export data to Excel
function exportToExcel($overdue_books) {
    // Set headers for Excel download
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename=overdue_books_' . date('Y-m-d') . '.xls');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Create and output the Excel content
    $output = fopen('php://output', 'w');
    
    // Add UTF-8 BOM for proper Excel encoding
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Add headers
    fputcsv($output, [
        'User Name',
        'Book Title',
        'Borrow Date',
        'Overdue Days',
        'Late Fee'
    ], "\t");
    
    // Add data rows
    foreach ($overdue_books as $record) {
        fputcsv($output, [
            $record['user_name'],
            $record['book_title'],
            $record['borrow_date'],
            $record['overdue_days'],
            '₱' . $record['late_fee']
        ], "\t");
    }
    
    fclose($output);
    exit;
}

// Handle button actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_reminder'])) {
        sendMassReminder($pdo);
        // Redirect to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } elseif (isset($_POST['export_excel'])) {
        exportToExcel($overdue_books);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-stats {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        .search-input {
            border-radius: 20px;
            padding-left: 2.5rem;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%236c757d" width="18px" height="18px"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>');
            background-repeat: no-repeat;
            background-position: 10px center;
        }
        .btn-custom {
            border-radius: 20px;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05) !important;
            cursor: pointer;
        }
        .badge {
            font-size: 0.85rem;
            padding: 0.5em 1em;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .progress {
            height: 4px;
            margin-top: 5px;
        }
        .action-buttons .btn {
            margin: 0 2px;
            padding: 0.375rem 0.75rem;
            transition: all 0.2s;
        }
        .action-buttons .btn:hover {
            transform: scale(1.1);
        }
        .stats-icon {
            font-size: 2.5rem;
            opacity: 0.3;
            position: absolute;
            right: 1rem;
            bottom: 1rem;
        }
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php"><i class="fas fa-book-reader me-2"></i>Library Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-8">
                <h1><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h1>
            </div>
            <div class="col-md-4 text-end">
                <form method="post" style="display: inline;">
                    <button type="submit" name="export_excel" class="btn btn-success btn-custom">
                        <i class="fas fa-file-export me-1"></i> Export Data
                    </button>
                </form>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white card-stats position-relative overflow-hidden">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-peso-sign me-2"></i>Total Outstanding Fees</h5>
                        <h2 class="display-4">₱<?= htmlspecialchars($total_fees) ?></h2>
                        <div class="progress">
                            <div class="progress-bar bg-white" style="width: 70%" role="progressbar"></div>
                        </div>
                        <i class="fas fa-peso-sign stats-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white card-stats">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-clock me-2"></i>Overdue Books</h5>
                        <h2 class="display-4"><?= count($overdue_books) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white card-stats">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-users me-2"></i>Users with Overdues</h5>
                        <h2 class="display-4"><?= count(array_unique(array_column($overdue_books, 'user_name'))) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" class="d-flex gap-2 flex-wrap">
                            <button type="submit" name="send_reminder" class="btn btn-outline-primary btn-custom">
                                <i class="fas fa-envelope me-2"></i>Send Mass Reminder
                            </button>
                            <button type="submit" name="export_excel" class="btn btn-outline-success btn-custom">
                                <i class="fas fa-file-excel me-2"></i>Export to Excel
                            </button>
                            <button type="button" onclick="window.print()" class="btn btn-outline-info btn-custom">
                                <i class="fas fa-print me-2"></i>Print Report
                            </button>
                          
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0"><i class="fas fa-exclamation-circle me-2"></i>Overdue Books</h2>
                <div class="input-group w-auto">
                    <input type="text" class="form-control search-input" id="searchTable" placeholder="Search...">
                    <button class="btn btn-outline-secondary btn-custom" type="button"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th><i class="fas fa-user me-1"></i> User Name</th>
                                <th><i class="fas fa-book me-1"></i> Book Title</th>
                                <th><i class="fas fa-calendar me-1"></i> Borrow Date</th>
                                <th><i class="fas fa-hourglass-half me-1"></i> Overdue Days</th>
                                <th><i class="fas fa-peso-sign me-1"></i> Late Fee</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($overdue_books as $record): ?>
                                <tr>
                                    <td><?= htmlspecialchars($record['user_name']) ?></td>
                                    <td><?= htmlspecialchars($record['book_title']) ?></td>
                                    <td><?= htmlspecialchars($record['borrow_date']) ?></td>
                                    <td>
                                        <span class="badge bg-danger rounded-pill">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            <?= htmlspecialchars($record['overdue_days']) ?> days
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">₱<?= htmlspecialchars($record['late_fee']) ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-primary" title="Send Reminder"><i class="fas fa-envelope"></i></button>
                                            <button class="btn btn-success" title="Mark as Returned"><i class="fas fa-check"></i></button>
                                            <button class="btn btn-danger" title="Report Issue"><i class="fas fa-flag"></i></button>
                                        </div>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced search functionality with highlighting
        const searchTable = document.getElementById('searchTable');
        searchTable.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const match = text.includes(searchText);
                row.style.display = match ? '' : 'none';
                
                if (match && searchText) {
                    highlightText(row, searchText);
                } else {
                    removeHighlight(row);
                }
            });
        });

        // Add tooltips to all buttons
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Function to highlight searched text
        function highlightText(element, searchText) {
            element.querySelectorAll('td').forEach(td => {
                const originalText = td.textContent;
                if (!td.querySelector('button')) { // Skip buttons
                    const highlightedText = originalText.replace(
                        new RegExp(searchText, 'gi'),
                        match => `<mark class="bg-warning">${match}</mark>`
                    );
                    td.innerHTML = highlightedText;
                }
            });
        }

        function removeHighlight(element) {
            element.querySelectorAll('td').forEach(td => {
                if (!td.querySelector('button')) { // Skip buttons
                    td.innerHTML = td.textContent;
                }
            });
        }
    });
    </script>
</body>
</html>
