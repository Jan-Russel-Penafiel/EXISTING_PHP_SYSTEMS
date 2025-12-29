<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name'], $_POST['email'])) {
        // Handle user registration
        $name = $_POST['name'];
        $email = $_POST['email'];
        $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->execute([$name, $email]);
    } elseif (isset($_POST['delete_id'])) {
        // Handle user deletion
        try {
            $pdo->beginTransaction();
            
            // First delete associated borrow records
            $delete_id = $_POST['delete_id'];
            $stmt = $pdo->prepare("DELETE FROM borrow_records WHERE user_id = ?");
            $stmt->execute([$delete_id]);
            
            // Then delete the user
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$delete_id]);
            
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            // You might want to handle the error more gracefully here
            echo "<script>alert('Cannot delete user with active records');</script>";
        }
    } elseif (isset($_POST['edit_id'], $_POST['edit_name'], $_POST['edit_email'])) {
        // Handle user update
        $edit_id = $_POST['edit_id'];
        $edit_name = $_POST['edit_name'];
        $edit_email = $_POST['edit_email'];
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt->execute([$edit_name, $edit_email, $edit_id]);
    }
}

$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress@0.2.0/nprogress.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
        <a class="navbar-brand" href="admin_dashboard.php"><i class="bi bi-people-fill"></i> User Management</a>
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
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0"><i class="bi bi-person-plus"></i> Register New User</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter email address" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-plus-circle"></i> Register
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="bi bi-list-ul"></i> User List</h5>
                        <input type="text" class="form-control w-auto" id="userSearch" placeholder="Search users..." style="max-width: 200px;">
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush" id="userList">
                            <?php foreach ($users as $user): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-person text-primary"></i>
                                        <span class="ms-2 fw-medium"><?= htmlspecialchars($user['name']) ?></span>
                                        <span class="text-muted ms-2"><?= htmlspecialchars($user['email']) ?></span>
                                    </div>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="editUser(<?= $user['id'] ?>, '<?= htmlspecialchars($user['name']) ?>', '<?= htmlspecialchars($user['email']) ?>')"><i class="bi bi-pencil"></i></button>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="delete_id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form method="POST">
                    <div class="modal-header border-bottom border-light">
                        <h5 class="modal-title">
                            <i class="bi bi-pencil-square text-primary me-2"></i>
                            Edit User
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="edit_id" id="editUserId">
                        <div class="mb-3">
                            <label for="editUserName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="editUserName" name="edit_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editUserEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editUserEmail" name="edit_email" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-light">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Simple search functionality
    document.getElementById('userSearch').addEventListener('input', function(e) {
        const search = e.target.value.toLowerCase();
        const items = document.querySelectorAll('#userList .list-group-item');
        const userList = document.getElementById('userList');
        
        let hasVisibleItems = false;
        
        items.forEach(item => {
            const name = item.querySelector('.fw-medium').textContent.toLowerCase();
            const email = item.querySelector('.text-muted').textContent.toLowerCase();
            
            // Search in both name and email
            const matchName = name.includes(search);
            const matchEmail = email.includes(search);
            
            // Show item if either name or email matches
            if (matchName || matchEmail) {
                item.style.display = '';
                hasVisibleItems = true;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Collapse the list if no results found
        if (!hasVisibleItems && search !== '') {
            userList.style.display = 'none';
        } else {
            userList.style.display = '';
        }
    });

    let editModal;
    
    document.addEventListener('DOMContentLoaded', function() {
        editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    });

    function editUser(id, name, email) {
        document.getElementById('editUserId').value = id;
        document.getElementById('editUserName').value = name;
        document.getElementById('editUserEmail').value = email;
        editModal.show();
    }
    </script>

    <style>
    :root {
        --primary-color: #0d6efd;
        --hover-bg: #f8f9fa;
        --card-border-radius: 12px;
        --transition: all 0.3s ease;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
    }

    .navbar {
        background: linear-gradient(90deg, #4776E6, #8E54E9) !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .card {
        border-radius: var(--card-border-radius);
        transition: var(--transition);
        border: none;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
    }

    .card-header {
        border-top-left-radius: var(--card-border-radius) !important;
        border-top-right-radius: var(--card-border-radius) !important;
    }

    .list-group-item {
        padding: 1rem 1.25rem;
        transition: var(--transition);
        border-left: 4px solid transparent;
        margin-bottom: 0.5rem;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    .list-group-item:hover {
        border-left: 4px solid var(--primary-color);
        background-color: var(--hover-bg);
        transform: translateX(5px);
    }

    .btn {
        padding: 0.5rem 1rem;
        font-weight: 500;
        border-radius: 8px;
    }

    .btn-primary {
        background: linear-gradient(90deg, #4776E6, #8E54E9);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(90deg, #4776E6, #8E54E9);
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .form-control {
        border-radius: 8px;
        padding: 0.6rem 1rem;
        border: 1px solid #e0e0e0;
        background: #f8f9fa;
    }

    .form-control:focus {
        background: #fff;
        border-color: #4776E6;
        box-shadow: 0 0 0 3px rgba(71, 118, 230, 0.1);
    }

    .modal-content {
        border-radius: 16px;
        border: none;
    }

    .modal.fade .modal-dialog {
        transition: transform 0.2s ease-out;
        transform: scale(0.95);
    }

    .modal.show .modal-dialog {
        transform: scale(1);
    }

    /* Enhanced Toast Styling */
    .custom-toast {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        padding: 1rem;
        opacity: 0;
        transform: translateX(100%);
        transition: all 0.3s ease;
        border-left: 4px solid #4776E6;
    }

    /* Animation for list items */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    #userList .list-group-item {
        animation: fadeIn 0.3s ease forwards;
    }

    /* Improved search input */
    #userSearch {
        background: #fff;
        border: 1px solid #e0e0e0;
        padding-left: 2.5rem;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23999' class='bi bi-search' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 10px center;
    }
    </style>
</body>
</html>
