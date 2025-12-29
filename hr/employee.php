<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle employee creation/update/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure we're sending JSON responses for all AJAX requests
    header('Content-Type: application/json');

    // Handle task creation
    if (isset($_POST['create_task'])) {
        try {
            if (!isset($_POST['employee_id'], $_POST['title'], $_POST['status'], $_POST['due_date'])) {
                throw new Exception('Missing required task fields');
            }
            
            $employee_id = $_POST['employee_id'];
            $title = $_POST['title'];
            $description = $_POST['description'] ?? '';
            $status = $_POST['status'];
            $due_date = $_POST['due_date'];
            
            $stmt = $conn->prepare("INSERT INTO tasks (employee_id, title, description, status, due_date) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("issss", $employee_id, $title, $description, $status, $due_date);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }

    // Handle schedule creation
    if (isset($_POST['create_schedule'])) {
        try {
            if (!isset($_POST['employee_id'], $_POST['shift_start'], $_POST['shift_end'])) {
                throw new Exception('Missing required schedule fields');
            }
            
            $employee_id = $_POST['employee_id'];
            $shift_start = $_POST['shift_start'];
            $shift_end = $_POST['shift_end'];
            
            $stmt = $conn->prepare("INSERT INTO schedules (employee_id, shift_start, shift_end) VALUES (?, ?, ?)");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("iss", $employee_id, $shift_start, $shift_end);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }

    // Handle performance review creation
    if (isset($_POST['create_review'])) {
        try {
            if (!isset($_POST['employee_id'], $_POST['rating'], $_POST['comments'])) {
                throw new Exception('Missing required review fields');
            }
            
            $employee_id = $_POST['employee_id'];
            $rating = $_POST['rating'];
            $comments = $_POST['comments'];
            $review_date = date('Y-m-d');
            
            $stmt = $conn->prepare("INSERT INTO performance_reviews (employee_id, review_date, rating, comments) VALUES (?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("isis", $employee_id, $review_date, $rating, $comments);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }

    if (isset($_POST['create_employee'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $department = $_POST['department'];
        $position = $_POST['position'];
        $join_date = $_POST['join_date'];
        $salary = $_POST['salary'];
        
        $stmt = $conn->prepare("INSERT INTO employees (name, email, department, position, join_date, salary) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssd", $name, $email, $department, $position, $join_date, $salary);
        $stmt->execute();
    }
    
    // Handle update
    if (isset($_POST['employee_id']) && !isset($_POST['delete'])) {
        header('Content-Type: application/json');
        try {
            $id = $_POST['employee_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $department = $_POST['department'];
            $position = $_POST['position'];
            $join_date = $_POST['join_date'];
            $salary = $_POST['salary'];
            
            $stmt = $conn->prepare("UPDATE employees SET name=?, email=?, department=?, position=?, join_date=?, salary=? WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("sssssdi", $name, $email, $department, $position, $join_date, $salary, $id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }
    
    // Handle delete
    if (isset($_POST['delete']) && isset($_POST['employee_id'])) {
        $id = $_POST['employee_id'];
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Delete the employee
            $stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            
            // Renumber the IDs
            $sql = "SET @count = 0;";
            $conn->query($sql);
            
            $sql = "UPDATE employees SET id = @count:= @count + 1 ORDER BY id;";
            $conn->query($sql);
            
            // Reset auto increment
            $sql = "ALTER TABLE employees AUTO_INCREMENT = 1;";
            $conn->query($sql);
            
            $conn->commit();
            
            // Return success response for AJAX
            echo json_encode(['success' => true]);
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }

    // Handle schedule deletion
    if (isset($_POST['delete_schedule']) && isset($_POST['schedule_id'])) {
        $id = $_POST['schedule_id'];
        $stmt = $conn->prepare("DELETE FROM schedules WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode(['success' => true]);
        exit();
    }

    // Handle performance review deletion
    if (isset($_POST['delete_review']) && isset($_POST['review_id'])) {
        $id = $_POST['review_id'];
        $stmt = $conn->prepare("DELETE FROM performance_reviews WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode(['success' => true]);
        exit();
    }

    // Handle task update
    if (isset($_POST['update_task'])) {
        try {
            if (!isset($_POST['task_id'], $_POST['employee_id'], $_POST['title'], $_POST['status'], $_POST['due_date'])) {
                throw new Exception('Missing required task fields');
            }
            
            $task_id = $_POST['task_id'];
            $employee_id = $_POST['employee_id'];
            $title = $_POST['title'];
            $description = $_POST['description'] ?? '';
            $status = $_POST['status'];
            $due_date = $_POST['due_date'];
            
            $stmt = $conn->prepare("UPDATE tasks SET employee_id=?, title=?, description=?, status=?, due_date=? WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("issssi", $employee_id, $title, $description, $status, $due_date, $task_id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }

    // Handle task deletion
    if (isset($_POST['delete_task']) && isset($_POST['task_id'])) {
        try {
            $task_id = $_POST['task_id'];
            $stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("i", $task_id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }

    // Handle schedule update
    if (isset($_POST['update_schedule'])) {
        try {
            if (!isset($_POST['schedule_id'], $_POST['employee_id'], $_POST['shift_start'], $_POST['shift_end'])) {
                throw new Exception('Missing required schedule fields');
            }
            
            $schedule_id = $_POST['schedule_id'];
            $employee_id = $_POST['employee_id'];
            $shift_start = $_POST['shift_start'];
            $shift_end = $_POST['shift_end'];
            
            $stmt = $conn->prepare("UPDATE schedules SET employee_id=?, shift_start=?, shift_end=? WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("issi", $employee_id, $shift_start, $shift_end, $schedule_id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }

    // Handle performance review update
    if (isset($_POST['update_review'])) {
        try {
            if (!isset($_POST['review_id'], $_POST['employee_id'], $_POST['rating'], $_POST['comments'])) {
                throw new Exception('Missing required review fields');
            }
            
            $review_id = $_POST['review_id'];
            $employee_id = $_POST['employee_id'];
            $rating = $_POST['rating'];
            $comments = $_POST['comments'];
            
            $stmt = $conn->prepare("UPDATE performance_reviews SET employee_id=?, rating=?, comments=? WHERE id=?");
            if (!$stmt) {
                throw new Exception($conn->error);
            }
            
            $stmt->bind_param("issi", $employee_id, $rating, $comments, $review_id);
            
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
            
            echo json_encode(['success' => true]);
            exit();
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit();
        }
    }
}

// Add this new section to handle GET requests for employee data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['employee_id'])) {
    $id = $_GET['employee_id'];
    
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();
    
    echo json_encode($employee);
    exit();
}

// Add this new section near the other GET request handlers
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['get_employee'])) {
    header('Content-Type: application/json');
    $id = $_GET['get_employee'];
    
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();
    
    echo json_encode($employee);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS - Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
</head>

<style>
        :root {
            --primary-color: #E4002B;
            --secondary-color: #FFB800;
            --accent-color: #FFF9E6;
            --text-dark: #4A4A4A;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.9)),
                        url('https://images.unsplash.com/photo-1548550023-2bdb3c5beed7?ixlib=rb-1.2.1&auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            padding: 2rem;
            margin-top: 2rem;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        h1 {
            color: var(--primary-color);
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2.8rem;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card {
            border: none;
            border-radius: 20px;
            transition: transform 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-body {
            padding: 2rem;
        }

        .card-title {
            color: var(--text-dark);
            font-weight: 600;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        .table th {
            background: var(--primary-color);
            color: white;
        }

        .btn-warning {
            background: var(--secondary-color);
            border: none;
            color: white;
        }

        .btn-danger {
            background: var(--primary-color);
            border: none;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.8rem 1rem !important;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--secondary-color) !important;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--primary-color);">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <img src="chicken.jpg" alt="Logo" width="40" height="40" class="d-inline-block align-text-middle rounded-circle me-2">
                Russel's Chicken
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="employee.php">Employees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="payroll.php">Payroll</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="recruitment.php">Recruitment</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>Account
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="settings.php">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<body>
    <div class="container mt-5">
        
        <h1>
            
        <img src="chicken.jpg" alt="Russel's Chicken Delights" style="width: 80px; height: 80px; border-radius: 50%; margin-right: 15px;">
        Employee Management</h1>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Add New Employee</h5>
                        <form method="POST" id="employeeForm">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="department" class="form-label">Department</label>
                                <select class="form-select" name="department" id="department" onchange="updatePositions(this.value, 'position')" required>
                                    <option value="Farm Management">Farm Management</option>
                                    <option value="Production">Production</option>
                                    <option value="Feed and Nutrition">Feed and Nutrition</option>
                                    <option value="Processing and Packaging">Processing and Packaging</option>
                                    <option value="Quality Control">Quality Control</option>
                                    <option value="Sales and Marketing">Sales and Marketing</option>
                                    <option value="Distribution and Logistics">Distribution and Logistics</option>
                                    <option value="Research and Development">Research and Development</option>
                                    <option value="Human Resources">Human Resources</option>
                                    <option value="Finance and Accounting">Finance and Accounting</option>
                                    <option value="Information Technology">Information Technology</option>
                                    <option value="Compliance">Compliance</option>
                                    <option value="Sustainability">Sustainability</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="position" class="form-label">Position</label>
                                <select class="form-select" name="position" id="position" onchange="updateSalary(this.value)" required>
                                    <!-- Options will be populated dynamically -->
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="join_date" class="form-label">Join Date</label>
                                <input type="date" class="form-control" name="join_date" required>
                            </div>
                            <div class="mb-3">
                                <label for="salary" class="form-label">Salary</label>
                                <input type="number" class="form-control" name="salary" id="salary" step="0.01"  required>
                            </div>
                            <button type="submit" name="create_employee" class="btn btn-primary">Add Employee</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Stats</h5>
                        <?php
                        // Get employee statistics
                        $total = $conn->query("SELECT COUNT(*) as count FROM employees")->fetch_assoc()['count'];
                        $dept_count = $conn->query("SELECT COUNT(DISTINCT department) as count FROM employees")->fetch_assoc()['count'];
                        $avg_salary = $conn->query("SELECT AVG(salary) as avg FROM employees")->fetch_assoc()['avg'];
                        ?>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Total Employees</h6>
                                        <h3><?php echo $total; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Departments</h6>
                                        <h3><?php echo $dept_count; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Avg Salary</h6>
                                        <h3>₱<?php echo number_format($avg_salary, 2); ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-body">
                <ul class="nav nav-tabs" id="employeeTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#directory">Directory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tasks">Tasks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#schedules">Schedules</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#performance">Performance</a>
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <div class="tab-pane fade show active" id="directory">
                        <table id="employeeTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Position</th>
                                    <th>Join Date</th>
                                    <th>Salary</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM employees ORDER BY name";
                                $result = $conn->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>{$row['id']}</td>";
                                    echo "<td>{$row['name']}</td>";
                                    echo "<td>{$row['email']}</td>";
                                    echo "<td>{$row['department']}</td>";
                                    echo "<td>{$row['position']}</td>";
                                    echo "<td>" . date('Y-m-d', strtotime($row['join_date'])) . "</td>";
                                    echo "<td>₱" . number_format($row['salary'], 2) . "</td>";
                                    echo "<td>
                                            <button class='btn btn-sm btn-warning' 
                                                    onclick='editEmployee({$row['id']})'>
                                                Edit
                                            </button>
                                            <button class='btn btn-sm btn-danger' 
                                                    onclick='deleteEmployee({$row['id']})'>
                                                Delete
                                            </button>
                                          </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane fade" id="tasks">
                        <button class="btn btn-primary mb-3" onclick="showTaskModal()">Add New Task</button>
                        <table id="taskTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Task</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT t.*, e.name FROM tasks t JOIN employees e ON t.employee_id = e.id ORDER BY due_date";
                                $result = $conn->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>{$row['name']}</td>";
                                    echo "<td>{$row['title']}</td>";
                                    echo "<td>{$row['status']}</td>";
                                    echo "<td>{$row['due_date']}</td>";
                                    echo "<td>
                                            <button class='btn btn-sm btn-warning' onclick='editTask({$row['id']})'>Edit</button>
                                            <button class='btn btn-sm btn-danger' onclick='deleteTask({$row['id']})'>Delete</button>
                                          </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane fade" id="schedules">
                        <button class="btn btn-primary mb-3" onclick="showScheduleModal()">Add New Schedule</button>
                        <table id="scheduleTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Shift Start</th>
                                    <th>Shift End</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT s.*, e.name FROM schedules s JOIN employees e ON s.employee_id = e.id ORDER BY shift_start";
                                $result = $conn->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>{$row['name']}</td>";
                                    echo "<td>{$row['shift_start']}</td>";
                                    echo "<td>{$row['shift_end']}</td>";
                                    echo "<td>
                                            <button class='btn btn-sm btn-warning' onclick='editSchedule({$row['id']})'>Edit</button>
                                            <button class='btn btn-sm btn-danger' onclick='deleteSchedule({$row['id']})'>Delete</button>
                                          </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane fade" id="performance">
                        <button class="btn btn-primary mb-3" onclick="showPerformanceModal()">Add Performance Review</button>
                        <table id="performanceTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Review Date</th>
                                    <th>Rating</th>
                                    <th>Comments</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT p.*, e.name FROM performance_reviews p JOIN employees e ON p.employee_id = e.id ORDER BY review_date DESC";
                                $result = $conn->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>{$row['name']}</td>";
                                    echo "<td>{$row['review_date']}</td>";
                                    echo "<td>{$row['rating']}/5</td>";
                                    echo "<td>{$row['comments']}</td>";
                                    echo "<td>
                                            <button class='btn btn-sm btn-warning' onclick='editPerformance({$row['id']})'>Edit</button>
                                            <button class='btn btn-sm btn-danger' onclick='deletePerformance({$row['id']})'>Delete</button>
                                          </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editEmployeeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editEmployeeForm">
                        <input type="hidden" name="employee_id" id="edit_employee_id">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_department" class="form-label">Department</label>
                            <select class="form-select" id="edit_department" name="department" onchange="updatePositions(this.value, 'edit_position')" required>
                                <option value="Farm Management">Farm Management</option>
                                <option value="Production">Production</option>
                                <option value="Feed and Nutrition">Feed and Nutrition</option>
                                <option value="Processing and Packaging">Processing and Packaging</option>
                                <option value="Quality Control">Quality Control</option>
                                <option value="Sales and Marketing">Sales and Marketing</option>
                                <option value="Distribution and Logistics">Distribution and Logistics</option>
                                <option value="Research and Development">Research and Development</option>
                                <option value="Human Resources">Human Resources</option>
                                <option value="Finance and Accounting">Finance and Accounting</option>
                                <option value="Information Technology">Information Technology</option>
                                <option value="Compliance">Compliance</option>
                                <option value="Sustainability">Sustainability</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_position" class="form-label">Position</label>
                            <select class="form-select" id="edit_position" name="position" required>
                                <!-- Options will be populated dynamically -->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_join_date" class="form-label">Join Date</label>
                            <input type="date" class="form-control" id="edit_join_date" name="join_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_salary" class="form-label">Salary</label>
                            <input type="number" class="form-control" id="edit_salary" name="salary" step="0.01" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="updateEmployee()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="taskForm">
                        <input type="hidden" name="task_id">
                        <div class="mb-3">
                            <label class="form-label">Employee</label>
                            <select class="form-select" name="employee_id" required>
                                <?php
                                $result = $conn->query("SELECT id, name FROM employees ORDER BY name");
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="Pending">Pending</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" class="form-control" name="due_date" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveTask()">Save Task</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="scheduleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="scheduleForm">
                        <input type="hidden" name="schedule_id">
                        <div class="mb-3">
                            <label class="form-label">Employee</label>
                            <select class="form-select" name="employee_id" required>
                                <?php
                                $result = $conn->query("SELECT id, name FROM employees ORDER BY name");
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Shift Start</label>
                            <input type="datetime-local" class="form-control" name="shift_start" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Shift End</label>
                            <input type="datetime-local" class="form-control" name="shift_end" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveSchedule()">Save Schedule</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="performanceModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Performance Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="performanceForm">
                        <input type="hidden" name="review_id">
                        <div class="mb-3">
                            <label class="form-label">Employee</label>
                            <select class="form-select" name="employee_id" required>
                                <?php
                                $result = $conn->query("SELECT id, name FROM employees ORDER BY name");
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rating (1-5)</label>
                            <input type="number" class="form-control" name="rating" min="1" max="5" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comments</label>
                            <textarea class="form-control" name="comments" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="savePerformance()">Save Review</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>

function showTaskModal() {
    new bootstrap.Modal(document.getElementById('taskModal')).show();
}

function saveTask() {
    const formData = new FormData(document.getElementById('taskForm'));
    formData.append('create_task', true);
    
    // Debug: Log the data being sent
    console.log('Task Data:', Object.fromEntries(formData));
    
    $.ajax({
        url: 'employee.php',
        type: 'POST',
        data: Object.fromEntries(formData),
        beforeSend: function() {
            console.log('Sending task request...');
        },
        success: function(response) {
            console.log('Raw response:', response);
            try {
                // Try to parse the response if it's a string
                const result = typeof response === 'string' ? JSON.parse(response) : response;
                console.log('Parsed response:', result);
                
                if (result.success) {
                    $('#taskModal').modal('hide');
                    location.reload();
                } else {
                    alert('Error: ' + (result.error || 'Unknown error occurred'));
                }
            } catch (e) {
                console.error('Parse error:', e);
                console.error('Response that failed to parse:', response);
                alert('Error processing response. Check console for details.');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', {
                status: status,
                error: error,
                response: xhr.responseText
            });
            alert('Failed to save task. Check console for details.');
        }
    });
}

        $(document).ready(function() {
            $('#employeeTable').DataTable();
        });
        
        function editEmployee(employeeId) {
            $.ajax({
                url: 'employee.php',
                type: 'GET',
                data: { get_employee: employeeId },
                success: function(response) {
                    // Populate modal fields
                    $('#edit_employee_id').val(response.id);
                    $('#edit_name').val(response.name);
                    $('#edit_email').val(response.email);
                    $('#edit_department').val(response.department);
                    
                    // Update positions dropdown for the department
                    updatePositions(response.department, 'edit_position');
                    
                    // Set the position after positions are updated
                    setTimeout(() => {
                        $('#edit_position').val(response.position);
                    }, 100);
                    
                    $('#edit_join_date').val(response.join_date);
                    $('#edit_salary').val(response.salary);
                    
                    // Show modal
                    new bootstrap.Modal(document.getElementById('editEmployeeModal')).show();
                },
                error: function() {
                    alert('Error fetching employee data');
                }
            });
        }
        
        function updateEmployee() {
            const form = document.getElementById('editEmployeeForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);
            
            $.ajax({
                url: 'employee.php',
                type: 'POST',
                data: data,
                dataType: 'json', // Explicitly expect JSON response
                success: function(response) {
                    if (response.success) {
                        $('#editEmployeeModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + (response.error || 'Unknown error occurred'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Update error:', xhr.responseText);
                    alert('Error updating employee: ' + error);
                }
            });
        }
        
        function deleteEmployee(employeeId) {
            if (confirm('Are you sure you want to delete this employee?')) {
                $.ajax({
                    url: 'employee.php',
                    type: 'POST',
                    data: { 
                        employee_id: employeeId,
                        delete: true
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function() {
                        alert('Error deleting employee');
                    }
                });
            }
        }

        // Form validation
        document.getElementById('employeeForm').addEventListener('submit', function(e) {
            const salary = document.querySelector('input[name="salary"]').value;
            if (salary <= 0) {
                alert('Salary must be greater than 0');
                e.preventDefault();
            }
        });

        const positions = {
            'Farm Management': {
                'Farm Manager': { min: 60000, max: 120000, default: 80000 },
                'Assistant Farm Manager': { min: 45000, max: 80000, default: 60000 },
                'Farm Workers': { min: 25000, max: 40000, default: 30000 },
                'Veterinarian': { min: 50000, max: 100000, default: 70000 }
            },
            'Production': {
                'Production Manager': { min: 55000, max: 110000, default: 75000 },
                'Hatchery Supervisor': { min: 45000, max: 85000, default: 60000 },
                'Poultry Technicians': { min: 30000, max: 50000, default: 38000 },
                'Broiler/Laying House Supervisor': { min: 40000, max: 75000, default: 55000 }
            },
            'Feed and Nutrition': {
                'Nutritionist': { min: 50000, max: 95000, default: 65000 },
                'Feed Mill Manager': { min: 45000, max: 90000, default: 60000 },
                'Feed Technicians': { min: 28000, max: 45000, default: 35000 }
            },
            'Processing and Packaging': {
                'Processing Manager': { min: 50000, max: 100000, default: 70000 },
                'Quality Assurance Supervisor': { min: 40000, max: 75000, default: 55000 },
                'Machine Operators': { min: 25000, max: 45000, default: 32000 },
                'Packers': { min: 20000, max: 35000, default: 25000 }
            },
            'Quality Control': {
                'Quality Control Manager': { min: 55000, max: 100000, default: 70000 },
                'Quality Assurance Specialist': { min: 40000, max: 75000, default: 55000 },
                'Lab Technician': { min: 30000, max: 50000, default: 38000 },
                'Food Safety Inspector': { min: 35000, max: 65000, default: 45000 }
            },
            'Sales and Marketing': {
                'Sales Manager': { min: 60000, max: 120000, default: 80000 },
                'Marketing Manager': { min: 55000, max: 110000, default: 75000 },
                'Sales Representative': { min: 35000, max: 70000, default: 45000 },
                'Marketing Coordinator': { min: 30000, max: 60000, default: 40000 }
            },
            'Distribution and Logistics': {
                'Logistics Manager': { min: 50000, max: 100000, default: 70000 },
                'Warehouse Supervisor': { min: 40000, max: 75000, default: 55000 },
                'Fleet Coordinator': { min: 35000, max: 65000, default: 45000 },
                'Inventory Specialist': { min: 30000, max: 55000, default: 40000 }
            },
            'Research and Development': {
                'R&D Manager': { min: 65000, max: 130000, default: 85000 },
                'Research Scientist': { min: 50000, max: 100000, default: 70000 },
                'Product Developer': { min: 45000, max: 90000, default: 60000 },
                'Lab Coordinator': { min: 35000, max: 70000, default: 48000 }
            },
            'Human Resources': {
                'HR Manager': { min: 55000, max: 110000, default: 75000 },
                'HR Specialist': { min: 40000, max: 80000, default: 55000 },
                'Recruitment Coordinator': { min: 35000, max: 65000, default: 45000 },
                'Training Coordinator': { min: 35000, max: 70000, default: 48000 }
            },
            'Finance and Accounting': {
                'Finance Manager': { min: 60000, max: 120000, default: 80000 },
                'Senior Accountant': { min: 50000, max: 95000, default: 65000 },
                'Financial Analyst': { min: 45000, max: 85000, default: 60000 },
                'Bookkeeper': { min: 35000, max: 65000, default: 45000 }
            },
            'Information Technology': {
                'IT Manager': { min: 65000, max: 130000, default: 85000 },
                'Systems Administrator': { min: 50000, max: 95000, default: 65000 },
                'Network Engineer': { min: 45000, max: 90000, default: 60000 },
                'IT Support Specialist': { min: 35000, max: 70000, default: 48000 }
            },
            'Compliance': {
                'Compliance Manager': { min: 55000, max: 110000, default: 75000 },
                'Compliance Officer': { min: 45000, max: 85000, default: 60000 },
                'Regulatory Specialist': { min: 40000, max: 80000, default: 55000 },
                'Documentation Coordinator': { min: 35000, max: 65000, default: 45000 }
            },
            'Sustainability': {
                'Sustainability Manager': { min: 50000, max: 95000, default: 65000 },
                'Environmental Analysts': { min: 35000, max: 65000, default: 45000 },
                'Waste Management Specialists': { min: 30000, max: 55000, default: 40000 }
            }
        };

        function updatePositions(department, targetId) {
            const positionSelect = document.getElementById(targetId);
            const salaryInput = document.getElementById(targetId === 'position' ? 'salary' : 'edit_salary');
            positionSelect.innerHTML = '';
            
            Object.keys(positions[department]).forEach(position => {
                const option = document.createElement('option');
                option.value = position;
                const salaryRange = positions[department][position];
                option.textContent = `${position} (₱${salaryRange.min.toLocaleString()} - ₱${salaryRange.max.toLocaleString()})`;
                positionSelect.appendChild(option);
            });

            // Set default salary for the first position
            const firstPosition = Object.keys(positions[department])[0];
            const salaryRange = positions[department][firstPosition];
            salaryInput.value = salaryRange.default;
            salaryInput.min = salaryRange.min;
            salaryInput.max = salaryRange.max;
            salaryInput.readOnly = true; // Make salary input readonly
        }

        function updateSalaryRange(department, position, targetId) {
            const salaryInput = document.getElementById(targetId === 'position' ? 'salary' : 'edit_salary');
            
            // Check if department and position exist in the positions object
            if (positions[department] && positions[department][position]) {
                const salaryRange = positions[department][position];
                salaryInput.value = salaryRange.default;
                salaryInput.min = salaryRange.min;
                salaryInput.max = salaryRange.max;
            } else {
                console.warn(`Salary range not found for ${department} - ${position}`);
                // Set default values if range not found
                salaryInput.value = '';
                salaryInput.min = 0;
                salaryInput.max = 999999;
            }
        }

        // Update the event listeners
        document.getElementById('position').addEventListener('change', function() {
            const department = document.getElementById('department').value;
            if (department && this.value) {
                updateSalaryRange(department, this.value, 'position');
            }
        });

        document.getElementById('edit_position').addEventListener('change', function() {
            const department = document.getElementById('edit_department').value;
            if (department && this.value) {
                updateSalaryRange(department, this.value, 'edit_position');
            }
        });

        // Update the department change handlers
        document.getElementById('department').addEventListener('change', function() {
            const position = document.getElementById('position').value;
            if (this.value && position) {
                updateSalaryRange(this.value, position, 'position');
            }
        });

        document.getElementById('edit_department').addEventListener('change', function() {
            const position = document.getElementById('edit_position').value;
            if (this.value && position) {
                updateSalaryRange(this.value, position, 'edit_position');
            }
        });

        // Initialize positions on page load
        document.addEventListener('DOMContentLoaded', function() {
            updatePositions('Farm Management', 'position');
        });

        const salaryRanges = {
            'Farm Management': {
                'Farm Manager': 60000,
                'Assistant Farm Manager': 45000,
                'Farm Workers': 25000,
                'Veterinarian': 50000
            },
            'Production': {
                'Production Manager': 55000,
                'Hatchery Supervisor': 45000,
                'Poultry Technicians': 30000,
                'Broiler/Laying House Supervisor': 40000
            },
            'Feed and Nutrition': {
                'Nutritionist': 50000,
                'Feed Mill Manager': 45000,
                'Feed Technicians': 28000
            },
            'Processing and Packaging': {
                'Processing Manager': 50000,
                'Quality Assurance Supervisor': 40000,
                'Machine Operators': 25000,
                'Packers': 20000
            },
            'Quality Control': {
                'Quality Control Manager': 55000,
                'Quality Assurance Specialist': 40000,
                'Lab Technician': 30000,
                'Food Safety Inspector': 35000
            },
            'Sales and Marketing': {
                'Sales Manager': 60000,
                'Marketing Manager': 55000,
                'Sales Representative': 35000,
                'Marketing Coordinator': 30000
            },
            'Distribution and Logistics': {
                'Logistics Manager': 50000,
                'Warehouse Supervisor': 40000,
                'Fleet Coordinator': 35000,
                'Inventory Specialist': 30000
            },
            'Research and Development': {
                'R&D Manager': 65000,
                'Research Scientist': 50000,
                'Product Developer': 45000,
                'Lab Coordinator': 35000
            },
            'Human Resources': {
                'HR Manager': 55000,
                'HR Specialist': 40000,
                'Recruitment Coordinator': 35000,
                'Training Coordinator': 35000
            },
            'Finance and Accounting': {
                'Finance Manager': 60000,
                'Senior Accountant': 50000,
                'Financial Analyst': 45000,
                'Bookkeeper': 35000
            },
            'Information Technology': {
                'IT Manager': 65000,
                'Systems Administrator': 50000,
                'Network Engineer': 45000,
                'IT Support Specialist': 35000
            },
            'Compliance': {
                'Compliance Manager': 55000,
                'Compliance Officer': 45000,
                'Regulatory Specialist': 40000,
                'Documentation Coordinator': 35000
            },
            'Sustainability': {
                'Sustainability Manager': 50000,
                'Environmental Analysts': 35000,
                'Waste Management Specialists': 30000
            }
        };

        function updatePositions(department, positionId) {
            const positionSelect = document.getElementById(positionId);
            positionSelect.innerHTML = '<option value="">Select Position</option>';
            
            if (department && salaryRanges[department]) {
                Object.keys(salaryRanges[department]).forEach(position => {
                    const option = document.createElement('option');
                    option.value = position;
                    option.textContent = position;
                    positionSelect.appendChild(option);
                });
            }
        }

        function updateSalary(position) {
            const department = document.getElementById('department').value;
            const salaryInput = document.getElementById('salary');
            
            if (department && position && salaryRanges[department][position]) {
                salaryInput.value = salaryRanges[department][position];
            } else {
                salaryInput.value = '';
            }
        }

        function showTaskModal() {
            new bootstrap.Modal(document.getElementById('taskModal')).show();
        }

        function saveTask() {
            const formData = new FormData(document.getElementById('taskForm'));
            formData.append('create_task', true);
            
            // Debug: Log the data being sent
            console.log('Task Data:', Object.fromEntries(formData));
            
            $.ajax({
                url: 'employee.php',
                type: 'POST',
                data: Object.fromEntries(formData),
                beforeSend: function() {
                    console.log('Sending task request...');
                },
                success: function(response) {
                    console.log('Raw response:', response);
                    try {
                        // Try to parse the response if it's a string
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        console.log('Parsed response:', result);
                        
                        if (result.success) {
                            $('#taskModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + (result.error || 'Unknown error occurred'));
                        }
                    } catch (e) {
                        console.error('Parse error:', e);
                        console.error('Response that failed to parse:', response);
                        alert('Error processing response. Check console for details.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                    alert('Failed to save task. Check console for details.');
                }
            });
        }

        function showScheduleModal() {
            new bootstrap.Modal(document.getElementById('scheduleModal')).show();
        }

        function showPerformanceModal() {
            new bootstrap.Modal(document.getElementById('performanceModal')).show();
        }

        function saveSchedule() {
            const formData = new FormData(document.getElementById('scheduleForm'));
            formData.append('create_schedule', true);
            
            // Debug: Log the data being sent
            console.log('Schedule Data:', Object.fromEntries(formData));
            
            $.ajax({
                url: 'employee.php',
                type: 'POST',
                data: Object.fromEntries(formData),
                beforeSend: function() {
                    console.log('Sending schedule request...');
                },
                success: function(response) {
                    console.log('Raw response:', response);
                    try {
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        console.log('Parsed response:', result);
                        
                        if (result.success) {
                            $('#scheduleModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + (result.error || 'Unknown error occurred'));
                        }
                    } catch (e) {
                        console.error('Parse error:', e);
                        console.error('Response that failed to parse:', response);
                        alert('Error processing response. Check console for details.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                    alert('Failed to save schedule. Check console for details.');
                }
            });
        }

        function savePerformance() {
            const formData = new FormData(document.getElementById('performanceForm'));
            formData.append('create_review', true);
            
            // Debug: Log the data being sent
            console.log('Performance Data:', Object.fromEntries(formData));
            
            $.ajax({
                url: 'employee.php',
                type: 'POST',
                data: Object.fromEntries(formData),
                beforeSend: function() {
                    console.log('Sending performance review request...');
                },
                success: function(response) {
                    console.log('Raw response:', response);
                    try {
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        console.log('Parsed response:', result);
                        
                        if (result.success) {
                            $('#performanceModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + (result.error || 'Unknown error occurred'));
                        }
                    } catch (e) {
                        console.error('Parse error:', e);
                        console.error('Response that failed to parse:', response);
                        alert('Error processing response. Check console for details.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                    alert('Failed to save performance review. Check console for details.');
                }
            });
        }

        function deleteSchedule(id) {
            if (confirm('Are you sure you want to delete this schedule?')) {
                $.ajax({
                    url: 'employee.php',
                    type: 'POST',
                    data: { 
                        schedule_id: id,
                        delete_schedule: true
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function() {
                        alert('Error deleting schedule');
                    }
                });
            }
        }

        function deletePerformance(id) {
            if (confirm('Are you sure you want to delete this performance review?')) {
                $.ajax({
                    url: 'employee.php',
                    type: 'POST',
                    data: { 
                        review_id: id,
                        delete_review: true
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function() {
                        alert('Error deleting performance review');
                    }
                });
            }
        }

        // Initialize DataTables for all tables
        $(document).ready(function() {
            $('#employeeTable').DataTable();
            $('#taskTable').DataTable();
            $('#scheduleTable').DataTable();
            $('#performanceTable').DataTable();
        });

        function editTask(taskId) {
            $.ajax({
                url: 'get_task.php',
                type: 'GET',
                data: { task_id: taskId },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        alert('Error: ' + response.error);
                        return;
                    }
                    
                    // Populate modal fields
                    $('#taskForm [name="task_id"]').val(response.id);
                    $('#taskForm [name="employee_id"]').val(response.employee_id);
                    $('#taskForm [name="title"]').val(response.title);
                    $('#taskForm [name="description"]').val(response.description);
                    $('#taskForm [name="status"]').val(response.status);
                    $('#taskForm [name="due_date"]').val(response.due_date);
                    
                    // Change modal title and button text
                    $('#taskModal .modal-title').text('Edit Task');
                    $('#taskModal .btn-primary').text('Update Task')
                        .attr('onclick', 'updateTask()');
                    
                    // Show modal
                    new bootstrap.Modal(document.getElementById('taskModal')).show();
                },
                error: function(xhr, status, error) {
                    alert('Error fetching task details: ' + error);
                }
            });
        }

        function updateTask() {
            const formData = new FormData(document.getElementById('taskForm'));
            formData.append('update_task', true);
            
            $.ajax({
                url: 'employee.php',
                type: 'POST',
                data: Object.fromEntries(formData),
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        $('#taskModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + result.error);
                    }
                }
            });
        }

        function deleteTask(taskId) {
            if (confirm('Are you sure you want to delete this task?')) {
                $.ajax({
                    url: 'employee.php',
                    type: 'POST',
                    data: { 
                        task_id: taskId,
                        delete_task: true
                    },
                    success: function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + result.error);
                        }
                    }
                });
            }
        }

        // Similar functions for schedules and performance reviews
        function editSchedule(scheduleId) {
            $.ajax({
                url: 'get_schedule.php',
                type: 'GET',
                data: { schedule_id: scheduleId },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        alert('Error: ' + response.error);
                        return;
                    }
                    
                    $('#scheduleForm [name="schedule_id"]').val(response.id);
                    $('#scheduleForm [name="employee_id"]').val(response.employee_id);
                    $('#scheduleForm [name="shift_start"]').val(response.shift_start);
                    $('#scheduleForm [name="shift_end"]').val(response.shift_end);
                    
                    $('#scheduleModal .modal-title').text('Edit Schedule');
                    $('#scheduleModal .btn-primary').text('Update Schedule')
                        .attr('onclick', 'updateSchedule()');
                    
                    new bootstrap.Modal(document.getElementById('scheduleModal')).show();
                },
                error: function(xhr, status, error) {
                    alert('Error fetching schedule details: ' + error);
                }
            });
        }

        function updateSchedule() {
            const formData = new FormData(document.getElementById('scheduleForm'));
            formData.append('update_schedule', true);
            
            $.ajax({
                url: 'employee.php',
                type: 'POST',
                data: Object.fromEntries(formData),
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        $('#scheduleModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + result.error);
                    }
                }
            });
        }

        function editPerformance(reviewId) {
            $.ajax({
                url: 'get_review.php',
                type: 'GET',
                data: { review_id: reviewId },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        alert('Error: ' + response.error);
                        return;
                    }
                    
                    $('#performanceForm [name="review_id"]').val(response.id);
                    $('#performanceForm [name="employee_id"]').val(response.employee_id);
                    $('#performanceForm [name="rating"]').val(response.rating);
                    $('#performanceForm [name="comments"]').val(response.comments);
                    
                    $('#performanceModal .modal-title').text('Edit Performance Review');
                    $('#performanceModal .btn-primary').text('Update Review')
                        .attr('onclick', 'updatePerformance()');
                    
                    new bootstrap.Modal(document.getElementById('performanceModal')).show();
                },
                error: function(xhr, status, error) {
                    alert('Error fetching review details: ' + error);
                }
            });
        }

        function updatePerformance() {
            const formData = new FormData(document.getElementById('performanceForm'));
            formData.append('update_review', true);
            
            $.ajax({
                url: 'employee.php',
                type: 'POST',
                data: Object.fromEntries(formData),
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        $('#performanceModal').modal('hide');
                        location.reload();
                    } else {
                        alert('Error: ' + result.error);
                    }
                }
            });
        }
    </script>
</body>
</html>
