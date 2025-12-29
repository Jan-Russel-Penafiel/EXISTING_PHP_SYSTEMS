<?php
session_start();

// Ensure the session token is set
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}



include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['token']) && $_POST['token'] === $_SESSION['token']) {
        unset($_SESSION['token']); // Invalidate the token after use

        // Remove the Edit and Delete operations, keep only Borrow
        if (isset($_POST['action']) && $_POST['action'] === 'borrow') {
            $id = $_POST['book_id'];

            // Check if there are available copies
            $stmt = $pdo->prepare("SELECT available_copies FROM books WHERE id = ?");
            $stmt->execute([$id]);
            $book = $stmt->fetch();

            if ($book && $book['available_copies'] > 0) {
                try {
                    // Start transaction
                    $pdo->beginTransaction();

                    // Update available copies
                    $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?");
                    $stmt->execute([$id]);

                    // Add record to borrow_records table
                    $stmt = $pdo->prepare("INSERT INTO borrow_records (book_id, user_id, borrow_date) VALUES (?, ?, NOW())");
                    $stmt->execute([$id, $_SESSION['user_id']]);

                    // Commit transaction
                    $pdo->commit();

                    $_SESSION['message'] = "Book borrowed successfully!";
                    $_SESSION['message_type'] = "success";
                } catch (Exception $e) {
                    // Rollback transaction on error
                    $pdo->rollBack();
                    $_SESSION['message'] = "Error occurred while borrowing the book.";
                    $_SESSION['message_type'] = "danger";
                }
            } else {
                $_SESSION['message'] = "No copies available to borrow.";
                $_SESSION['message_type'] = "danger";
            }
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    }
}

$books = $pdo->query("SELECT * FROM books")->fetchAll(PDO::FETCH_ASSOC);

// Generate a new token
$_SESSION['token'] = bin2hex(random_bytes(32));
?>
<!DOCTYPE html>
<html>
<head>
    <title><i class="fas fa-book"></i> Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #00fff2;
            --hover-color: #0ff0ff;
            --bg-color: #0a0a1f;
            --card-bg: rgba(16, 16, 44, 0.9);
            --text-primary: #ffffff;
            --text-secondary: #00fff2;
            --success-color: #00ff95;
            --danger-color: #ff3366;
        }

        body {
            background: linear-gradient(135deg, var(--bg-color) 0%, #1a1a3a 100%);
            padding: 3rem 0;
            min-height: 100vh;
            font-family: 'Orbitron', system-ui, -apple-system, sans-serif;
            color: var(--text-primary);
            position: relative;
        }

        /* Add cyber grid background effect */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                linear-gradient(90deg, var(--bg-color) 21px, transparent 1%) center,
                linear-gradient(var(--bg-color) 21px, transparent 1%) center,
                var(--primary-color);
            background-size: 22px 22px;
            opacity: 0.1;
            pointer-events: none;
        }

        .book-card {
            border: 1px solid rgba(0, 255, 242, 0.2);
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border-radius: 0.5rem;
            box-shadow: 0 0 15px rgba(0, 255, 242, 0.2);
        }

        .book-card::before {
            background: linear-gradient(90deg, var(--primary-color), transparent);
            height: 2px;
        }

        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 30px rgba(0, 255, 242, 0.3);
            border-color: var(--primary-color);
        }

        /* Add glowing effect to buttons */
        .btn-borrow {
            background: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            text-shadow: 0 0 5px var(--primary-color);
            box-shadow: 0 0 10px rgba(0, 255, 242, 0.2);
        }

        .btn-borrow:hover:not([disabled]) {
            background: var(--primary-color);
            color: var(--bg-color);
            box-shadow: 0 0 20px var(--primary-color);
        }

        /* Enhance badges */
        .badge {
            background: rgba(0, 255, 242, 0.1);
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            text-shadow: 0 0 5px var(--primary-color);
        }

        /* Add scanning line animation */
        .book-card::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 102%;
            background: linear-gradient(
                to bottom,
                transparent,
                rgba(0, 255, 242, 0.2),
                transparent
            );
            animation: scan 3s linear infinite;
        }

        @keyframes scan {
            0% { top: -100%; }
            100% { top: 200%; }
        }

        /* Add cyberpunk header style */
        .collection-header {
            border-bottom: 2px solid rgba(0, 255, 242, 0.3);
        }

        .collection-header::after {
            background: var(--primary-color);
            box-shadow: 0 0 10px var(--primary-color);
        }

        /* Glitch effect for titles */
        .card-title {
            position: relative;
            color: var(--text-primary);
            text-shadow: 0 0 5px var(--primary-color);
        }

        .card-title:hover {
            animation: glitch 0.5s infinite;
        }

        @keyframes glitch {
            0% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
            100% { transform: translate(0); }
        }

        /* Enhanced alert styling */
        .alert {
            background: rgba(16, 16, 44, 0.9);
            border: 1px solid var(--primary-color);
            color: var(--text-primary);
            box-shadow: 0 0 15px rgba(0, 255, 242, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .collection-header {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(0, 255, 242, 0.3);
            margin-top: -3.5rem;
        }

        .book-card {
            height: 100%;
            margin-bottom: 1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .card-title {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            /* Ensure long titles wrap properly */
            word-wrap: break-word;
        }

        .author-text {
            color: var(--text-secondary);
            margin-bottom: 1.5rem !important;
        }

        /* Adjust the row spacing */
        .row {
            margin-right: -1rem;
            margin-left: -1rem;
        }

        .col-md-6, .col-lg-4 {
            padding-right: 1rem;
            padding-left: 1rem;
        }

        /* Adjust alert positioning */
        .alert {
            margin-bottom: 2rem;
        }

        /* Ensure consistent button sizing */
        .btn-borrow {
            min-width: 100px;
            padding: 0.375rem 0.75rem;
        }

        /* Adjust badge positioning */
        .copies-badge {
            padding: 0.5rem 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= $_SESSION['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php 
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        <?php endif; ?>

        <div class="collection-header d-flex justify-content-between align-items-center">
            <h1 class="h2 mb-0 text-primary fw-bold">
                <i class="fas fa-book-open-reader me-2"></i>Library Collection
            </h1>
           
            <div class="d-flex align-items-center gap-3">
                <nav>
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link" href="user_dashboard.php"><i class="fas fa-home me-1"></i> Home</a>
                        </li>
                       
                    </ul>
                </nav>
                <span class="badge bg-primary rounded-pill px-4 py-2 fw-bold">
                    <i class="fas fa-book-open me-2"></i><?= count($books) ?> Books Available
                </span>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($books as $book): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 book-card">
                        <div class="card-body p-4">
                            <h5 class="card-title">
                                <i class="fas fa-book me-2 text-primary"></i><?= htmlspecialchars($book['title']) ?>
                            </h5>
                            <p class="card-text author-text mb-4">
                                <i class="fas fa-user-edit me-2"></i><?= htmlspecialchars($book['author']) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge copies-badge bg-<?= $book['available_copies'] > 0 ? 'success' : 'danger' ?> rounded-pill">
                                    <i class="fas fa-copy me-2"></i><?= $book['available_copies'] ?> copies
                                </span>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to borrow this book?');">
                                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                                    <input type="hidden" name="action" value="borrow">
                                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                    <button type="submit" class="btn btn-outline-primary btn-sm btn-borrow" <?= $book['available_copies'] == 0 ? 'disabled' : '' ?>>
                                        <i class="fas fa-book-reader me-2"></i>Borrow
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
