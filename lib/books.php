<?php
session_start();

// Ensure the session token is set
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

// Check if user is not logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['token']) && $_POST['token'] === $_SESSION['token']) {
        unset($_SESSION['token']); // Invalidate the token after use

        // Handle Edit Operation
        if (isset($_POST['action']) && $_POST['action'] === 'edit') {
            $id = $_POST['book_id'];
            $title = $_POST['title'];
            $author = $_POST['author'];
            $copies = $_POST['copies'];

            $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, available_copies = ? WHERE id = ?");
            $stmt->execute([$title, $author, $copies, $id]);
            
            $_SESSION['message'] = "Book updated successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
        // Add Delete Operation
        if (isset($_POST['action']) && $_POST['action'] === 'delete') {
            $id = $_POST['book_id'];
            
            $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['message'] = "Book deleted successfully!";
            $_SESSION['message_type'] = "success";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
        // Existing Add Operation
        else {
            $title = $_POST['title'];
            $author = $_POST['author'];
            $copies = $_POST['copies'];

            $stmt = $pdo->prepare("INSERT INTO books (title, author, available_copies) VALUES (?, ?, ?)");
            $stmt->execute([$title, $author, $copies]);
            
            $_SESSION['message'] = "Book added successfully!";
            $_SESSION['message_type'] = "success";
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
    <title>Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .book-card:hover {
            transform: translateY(-2px);
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Add Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php"><i class="fas fa-book-reader me-2"></i>Book Management</a>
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

    <div class="container">
        <!-- Modified Alert System -->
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

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="mb-0 h4"><i class="fas fa-plus-circle me-2"></i>Add New Book</h2>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                    <div class="col-md-4">
                        <label class="form-label">Book Title</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-book"></i></span>
                            <input type="text" class="form-control" name="title" placeholder="Enter book title" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Author</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user-edit"></i></span>
                            <input type="text" class="form-control" name="author" placeholder="Enter author name" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Copies</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-copy"></i></span>
                            <input type="number" class="form-control" name="copies" placeholder="Qty" required min="1">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                            <i class="fas fa-plus me-2"></i>Add Book
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="mb-0 h4"><i class="fas fa-books me-2"></i>Book Collection</h2>
                <span class="badge bg-primary rounded-pill">Total: <?= count($books) ?> books</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($books as $book): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 book-card">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">
                                        <i class="fas fa-book me-2"></i><?= htmlspecialchars($book['title']) ?>
                                    </h5>
                                    <p class="card-text">
                                        <i class="fas fa-user-edit me-2"></i><?= htmlspecialchars($book['author']) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-<?= $book['available_copies'] > 0 ? 'success' : 'danger' ?> rounded-pill">
                                            <i class="fas fa-copy me-1"></i><?= $book['available_copies'] ?> copies
                                        </span>
                                        <div>
                                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $book['id'] ?>">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </button>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Modal for each book -->
                        <div class="modal fade" id="editModal<?= $book['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Book</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                                            <input type="hidden" name="action" value="edit">
                                            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Book Title</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                                    <input type="text" class="form-control" name="title" 
                                                        value="<?= htmlspecialchars($book['title']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Author</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-user-edit"></i></span>
                                                    <input type="text" class="form-control" name="author" 
                                                        value="<?= htmlspecialchars($book['author']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Copies</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-copy"></i></span>
                                                    <input type="number" class="form-control" name="copies" 
                                                        value="<?= $book['available_copies'] ?>" required min="0">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
