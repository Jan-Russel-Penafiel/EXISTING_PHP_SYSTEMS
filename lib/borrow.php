<?php
session_start();

// Check if user is not logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Fetch all required data first
$users = $pdo->query("SELECT id, name FROM users")->fetchAll(PDO::FETCH_ASSOC);
$books = $pdo->query("SELECT id, title FROM books")->fetchAll(PDO::FETCH_ASSOC);
$borrowed_books = $pdo->query("
    SELECT br.id, b.title, u.name, br.borrow_date, br.late_fee, br.return_date 
    FROM borrow_records br
    JOIN books b ON br.book_id = b.id
    JOIN users u ON br.user_id = u.id
    WHERE br.return_date IS NULL
")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['borrow'])) {
        $user_id = $_POST['user_id'];
        $book_id = $_POST['book_id'];

        // Check borrowing limit
        $borrowed_count = $pdo->prepare("
            SELECT COUNT(*) FROM borrow_records WHERE user_id = ? AND return_date IS NULL
        ");
        $borrowed_count->execute([$user_id]);
        $active_borrows = $borrowed_count->fetchColumn();

        $user_limit = $pdo->prepare("SELECT borrowing_limit FROM users WHERE id = ?");
        $user_limit->execute([$user_id]);
        $limit = $user_limit->fetchColumn();

        if ($active_borrows >= $limit) {
            echo "Borrowing limit reached. Please return a book to borrow more.";
        } else {
            // Proceed with borrowing
            $stmt = $pdo->prepare("INSERT INTO borrow_records (user_id, book_id, borrow_date) VALUES (?, ?, CURDATE())");
            $stmt->execute([$user_id, $book_id]);

            $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?");
            $stmt->execute([$book_id]);
            
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    } elseif (isset($_POST['return'])) {
        $record_id = $_POST['record_id'];
    
        // Calculate late fee
        $borrow_details = $pdo->prepare("
            SELECT DATEDIFF(CURDATE(), borrow_date) AS overdue_days
            FROM borrow_records WHERE id = ?
        ");
        $borrow_details->execute([$record_id]);
        $overdue_days = $borrow_details->fetchColumn() - 14; // 14-day grace period
    
        $late_fee = ($overdue_days > 0) ? $overdue_days * 1.0 : 0; // $1 per day
    
        // Update return date and late fee
        $stmt = $pdo->prepare("UPDATE borrow_records SET return_date = CURDATE(), late_fee = ? WHERE id = ?");
        $stmt->execute([$late_fee, $record_id]);
    
        $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = (SELECT book_id FROM borrow_records WHERE id = ?)");
        $stmt->execute([$record_id]);
    
        echo "Book returned. Late fee: $$late_fee.";
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <!-- Add Bootstrap CSS, Font Awesome, and Custom Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: var(--primary-color) !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-size: 1.6rem;
            font-weight: bold;
            background: linear-gradient(45deg, #3498db, #2ecc71);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .card {
            border: none;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 1rem 1.5rem;
        }
        
        .btn {
            padding: 0.7rem 1.5rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, var(--accent-color), #2980b9);
            border: none;
        }
        
        .btn-success {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            border: none;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-select {
            border-radius: 10px;
            padding: 0.8rem 1rem;
            border: 2px solid #eee;
            transition: all 0.3s ease;
        }
        
        .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.1);
        }
        
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table th {
            background: var(--secondary-color);
            color: white;
            font-weight: 500;
            border: none;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .badge {
            padding: 0.5em 1em;
            border-radius: 8px;
        }
        
        .animate__animated {
            animation-duration: 0.5s;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 10px;
        }
        
        /* Loading Spinner */
        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        
        /* Stats Cards */
        .stats-card {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
        }
        
        .stats-card h3 {
            font-size: 2rem;
            margin: 0;
        }
        
        .stats-card p {
            opacity: 0.8;
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Loading Spinner -->
    <div class="spinner-overlay">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

     <!-- Add Google Font -->
     <style>
         .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
        <a class="navbar-brand animate__animated animate__fadeIn" href="index.php">
                <i class="fas fa-book-reader me-2"></i>Borrow Book Management
            </a>        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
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

    <div class="container py-4">
        <!-- Stats Row -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card animate__animated animate__fadeInUp">
                    <h3><?= count($borrowed_books) ?></h3>
                    <p><i class="fas fa-book me-2"></i>Books Currently Borrowed</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <h3><?= count($users) ?></h3>
                    <p><i class="fas fa-users me-2"></i>Registered Users</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <h3><?= count($books) ?></h3>
                    <p><i class="fas fa-database me-2"></i>Total Books</p>
                </div>
            </div>
        </div>

        <!-- Rest of your existing content with the new styles applied -->
        <!-- ... -->
    </div>

    <!-- Add your existing scripts -->
    <script>
        // Show loading spinner on form submit
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => {
                document.querySelector('.spinner-overlay').style.display = 'flex';
            });
        });

        // Add animation classes to elements as they appear
        const observerCallback = (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__fadeInUp');
                }
            });
        };

        const observer = new IntersectionObserver(observerCallback);
        document.querySelectorAll('.card').forEach(card => observer.observe(card));
    </script>
</body>
</html>
