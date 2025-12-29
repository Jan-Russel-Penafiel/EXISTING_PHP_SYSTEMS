
<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Add this function after the database connection
function calculateDeductions($basicSalary) {
    // SSS Contribution (simplified bracket)
    $sssContribution = min(1125, max(900, $basicSalary * 0.045));
    
    // PhilHealth Contribution (4% of monthly salary, split between employer and employee)
    $philhealthContribution = $basicSalary * 0.04 / 2; // Employee share only
    
    // Pag-IBIG Contribution
    $pagibigContribution = 100; // Fixed rate
    
    // Simple tax calculation (you may want to implement proper tax brackets)
    $taxableIncome = $basicSalary - ($sssContribution + $philhealthContribution + $pagibigContribution);
    $incomeTax = 0;
    
    if ($taxableIncome > 250000 / 12) { // Basic tax computation for monthly income
        $incomeTax = $taxableIncome * 0.20; // Simplified 20% tax rate
    }
    
    return [
        'sss' => $sssContribution,
        'philhealth' => $philhealthContribution,
        'pagibig' => $pagibigContribution,
        'tax' => $incomeTax,
        'total' => $sssContribution + $philhealthContribution + $pagibigContribution + $incomeTax,
        'status' => 'pending'
    ];
}

// Handle payroll processing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payroll'])) {
    $month = $_POST['month'];
    $year = $_POST['year'];
    
    // Check for existing payroll
    $check_stmt = $conn->prepare("SELECT COUNT(*) FROM payroll WHERE month = ? AND year = ?");
    $check_stmt->bind_param("ss", $month, $year);
    $check_stmt->execute();
    $check_stmt->bind_result($count);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($count > 0) {
        echo "<script>alert('Payroll for $month $year has already been processed!');</script>";
    } else {
        // Get all employees and process their payroll individually
        $emp_stmt = $conn->prepare("SELECT id, salary FROM employees");
        $emp_stmt->execute();
        $result = $emp_stmt->get_result();
        
        // Prepare the insert statement
        $insert_stmt = $conn->prepare("INSERT INTO payroll (employee_id, month, year, basic_salary, sss_deduction, philhealth_deduction, pagibig_deduction, tax_deduction, total_deductions, net_salary, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        while ($employee = $result->fetch_assoc()) {
            $deductions = calculateDeductions($employee['salary']);
            $netSalary = $employee['salary'] - $deductions['total'];
            $status = 'pending';
            
            $insert_stmt->bind_param(
                "issdddddddss",
                $employee['id'],
                $month,
                $year,
                $employee['salary'],
                $deductions['sss'],
                $deductions['philhealth'],
                $deductions['pagibig'],
                $deductions['tax'],
                $deductions['total'],
                $netSalary,
                $status
            );
            $insert_stmt->execute();
        }
        $emp_stmt->close();
        $insert_stmt->close();
    }
}

// Add queries to get dashboard statistics
$current_month = date('F');
$current_year = date('Y');

$stats_query = "SELECT 
    COALESCE(SUM(net_salary), 0) as total_payroll,
    COUNT(CASE WHEN month = ? AND year = ? THEN 1 END) as processed_count,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count
    FROM payroll";
$stats_stmt = $conn->prepare($stats_query);
$stats_stmt->bind_param("ss", $current_month, $current_year);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();

$total_payroll = $stats['total_payroll'];
$processed_count = $stats['processed_count'];
$pending_count = $stats['pending_count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS - Payroll Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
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
                        <a class="nav-link" href="employee.php">Employees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="payroll.php">Payroll</a>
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

    <div class="container mt-5">
        <h1>
            <img src="chicken.jpg" alt="Russel's Chicken Delights" style="width: 80px; height: 80px; border-radius: 50%; margin-right: 15px;">
            Payroll Management
        </h1>
        
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Process Payroll</h5>
                        <form method="POST" id="payrollForm" class="row g-2">
                            <div class="col-6">
                                <label for="month" class="form-label">Month</label>
                                <select class="form-select" name="month" id="month" required>
                                    <?php
                                    $months = ['January', 'February', 'March', 'April', 'May', 'June', 
                                             'July', 'August', 'September', 'October', 'November', 'December'];
                                    foreach ($months as $m) {
                                        echo "<option value='$m'>$m</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label for="year" class="form-label">Year</label>
                                <input type="number" class="form-control" name="year" id="year" 
                                       value="<?php echo date('Y'); ?>" required>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" name="process_payroll" class="btn btn-primary">Process Payroll</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Stats</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Total Payroll</h6>
                                        <h3>₱<?php echo number_format($total_payroll ?? 0, 2); ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Processed This Month</h6>
                                        <h3><?php echo $processed_count ?? 0; ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Pending Approval</h6>
                                        <h3><?php echo $pending_count ?? 0; ?></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Payroll History</h5>
                <div class="row mb-2">
                    <div class="col-md-2">
                        <select class="form-select" id="filterMonth">
                            <option value="">All Months</option>
                            <?php foreach ($months as $m) { echo "<option value='$m'>$m</option>"; } ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="filterYear">
                            <option value="">All Years</option>
                            <?php
                            for ($y = date('Y'); $y >= 2020; $y--) {
                                echo "<option value='$y'>$y</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="payrollTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>Basic Salary</th>
                                <th>Total Deductions</th>
                                <th>Net Salary</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT p.*, e.name as employee_name 
                                     FROM payroll p 
                                     JOIN employees e ON p.employee_id = e.id 
                                     ORDER BY p.year DESC, p.month DESC";
                            $result = $conn->query($query);
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>{$row['employee_name']}</td>";
                                echo "<td>{$row['month']}</td>";
                                echo "<td>{$row['year']}</td>";
                                echo "<td>₱" . number_format($row['basic_salary'], 2) . "</td>";
                                echo "<td>₱" . number_format($row['total_deductions'], 2) . "</td>";
                                echo "<td>₱" . number_format($row['net_salary'], 2) . "</td>";
                                echo "<td>{$row['status']}</td>";
                                echo "<td class='text-nowrap'>";
                                if ($row['status'] === 'pending') {
                                    echo "<button class='btn btn-sm btn-success me-1' 
                                            onclick='updatePayrollStatus({$row['id']}, \"approved\")'>
                                            Approve
                                        </button>
                                        <button class='btn btn-sm btn-danger me-1' 
                                            onclick='updatePayrollStatus({$row['id']}, \"rejected\")'>
                                            Reject
                                        </button>
                                        <button class='btn btn-sm btn-warning' 
                                            onclick='deletePayroll({$row['id']})'>
                                            Delete
                                        </button>";
                                } else {
                                    echo "<span class='badge bg-" . ($row['status'] === 'approved' ? 'success' : 'danger') . "'>" 
                                        . ucfirst($row['status']) . "</span>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable with custom filtering
            const table = $('#payrollTable').DataTable();
            
            // Add custom filtering
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                const selectedMonth = $('#filterMonth').val();
                const selectedYear = $('#filterYear').val();
                const rowMonth = data[1]; // Month column index
                const rowYear = data[2]; // Year column index
                
                if (
                    (selectedMonth === '' || selectedMonth === rowMonth) &&
                    (selectedYear === '' || selectedYear === rowYear)
                ) {
                    return true;
                }
                return false;
            });

            // Add event listeners for the filter controls
            $('#filterMonth, #filterYear').on('change', function() {
                table.draw();
            });
        });

        function updatePayrollStatus(payrollId, status) {
            // Find the current status from the table row
            const currentStatus = $(`button[onclick*="${payrollId}"]`).closest('tr').find('td:eq(6)').text().trim();
            
            // Check if the payroll is already approved or rejected
            if (currentStatus === 'approved' || currentStatus === 'rejected') {
                alert('This payroll entry has already been ' + currentStatus + ' and cannot be modified.');
                return;
            }

            if (confirm('Are you sure you want to ' + status + ' this payroll entry?')) {
                $.ajax({
                    url: 'update_payroll_status.php',
                    type: 'POST',
                    data: {
                        payroll_id: payrollId,
                        status: status
                    },
                    success: function(response) {
                        try {
                            const result = JSON.parse(response);
                            if (result.success) {
                                alert('Status updated successfully');
                                location.reload();
                            } else {
                                alert('Error: ' + (result.message || 'Unknown error'));
                            }
                        } catch (e) {
                            alert('Error processing response');
                        }
                    },
                    error: function() {
                        alert('Error updating status');
                    }
                });
            }
        }

        function deletePayroll(payrollId) {
            const currentStatus = $(`button[onclick*="${payrollId}"]`).closest('tr').find('td:eq(6)').text().trim();
            
            if (currentStatus === 'approved') {
                alert('Cannot delete approved payroll entries.');
                return;
            }

            if (confirm('Are you sure you want to delete this payroll entry? This action cannot be undone.')) {
                $.ajax({
                    url: 'delete_payroll.php',
                    type: 'POST',
                    data: {
                        payroll_id: payrollId
                    },
                    success: function(response) {
                        console.log('Raw response:', response);
                        try {
                            const result = typeof response === 'string' ? JSON.parse(response) : response;
                            if (result.success) {
                                alert('Payroll entry deleted successfully');
                                location.reload();
                            } else {
                                alert('Error: ' + (result.message || 'Unknown error'));
                            }
                        } catch (e) {
                            console.error('Parse error:', e);
                            alert('Server response error: ' + response);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Ajax error:', status, error);
                        alert('Error deleting payroll entry: ' + error);
                    }
                });
            }
        }
    </script>
</body>
</html> 