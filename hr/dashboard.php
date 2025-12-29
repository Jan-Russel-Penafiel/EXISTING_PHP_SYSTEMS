<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 12px;
        }
        
        .dropdown-item {
            padding: 0.7rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background-color: var(--accent-color);
            color: var(--primary-color);
        }
    </style>
</head>
<?php
require_once 'db.php';  // Changed from include to require_once

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

function getDepartmentDistribution($conn) {
    $stmt = $conn->prepare("
        SELECT department, COUNT(*) as count 
        FROM employees 
        GROUP BY department
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $labels = [];
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $labels[] = $row['department'];
        $data[] = $row['count'];
    }
    
    return [
        'labels' => $labels,
        'data' => $data
    ];
}

$deptData = getDepartmentDistribution($conn);
?>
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
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="employee.php">Employees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="payroll.php">Payroll</a>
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

    <div class="container">
        <h1>
            <img src="chicken.jpg" alt="Russel's Chicken Delights" style="width: 80px; height: 80px; border-radius: 50%; margin-right: 15px;">
            Russel's Chicken Delights Dashboard
        </h1>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-users me-2"></i>Employee Management</h5>
                        <p class="card-text">View and manage employee records, attendance, and performance.</p>
                        <a href="employee.php" class="btn btn-primary">Manage Employees</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-money-bill-wave me-2"></i>Payroll</h5>
                        <p class="card-text">Process salaries, bonuses, and manage compensation.</p>
                        <a href="payroll.php" class="btn btn-primary">View Payroll</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-user-plus me-2"></i>Recruitment</h5>
                        <p class="card-text">Manage job postings, applications, and hiring process.</p>
                        <a href="recruitment.php" class="btn btn-primary">Recruitment</a>
                    </div>
                </div>
            </div>
        </div>
      
</body>
</html>
<script>
document.getElementById('salaryForm').addEventListener('submit', function (e) {
    const salary = document.getElementById('salary').value;
    if (salary <= 0) {
        alert('Salary must be greater than 0');
        e.preventDefault();
    }
});

function updatePayrollStatus(payrollId, status) {
    $.ajax({
        url: 'update_payroll.php',
        type: 'POST',
        data: {
            payroll_id: payrollId,
            status: status
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert(response.message);
                // Refresh the DataTable
                $('#payrollTable').DataTable().ajax.reload();
            } else {
                alert('Error: ' + response.message);
            }
        }
    });
}

// Initialize DataTables
$(document).ready(function() {
    $('#employeeTable').DataTable();
    $('#payrollTable').DataTable();
    
    // Setup Employee Distribution Chart
    const deptData = <?php echo json_encode($deptData); ?>;
    const ctx1 = document.getElementById('employeeChart').getContext('2d');
    new Chart(ctx1, {
        type: 'pie',
        data: {
            labels: deptData.labels,
            datasets: [{
                data: deptData.data,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Employee Distribution by Department'
                }
            }
        }
    });
});
</script>
