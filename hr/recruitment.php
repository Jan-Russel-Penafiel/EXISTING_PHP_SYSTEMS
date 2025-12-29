<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS - Recruitment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
</head>


<?php
require_once 'db.php';

// Move session start to very beginning of script
([
    'cookie_httponly' => true,
    'cookie_secure' => true,
    'cookie_samesite' => 'Strict'
]);

// Add constant for allowed departments
const ALLOWED_DEPARTMENTS = [
    'Farm Management',
    'Production',
    'Feed and Nutrition',
    'Processing and Packaging',
    'Quality Control',
    'Sales and Marketing',
    'Distribution and Logistics',
    'Research and Development',
    'Human Resources',
    'Finance and Accounting',
    'Information Technology',
    'Compliance and Regulatory',
    'Sustainability'
];

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$facebook_available = false;
try {
    require_once 'facebook_config.php';
    $facebook_available = true;
} catch (Exception $e) {
    error_log("Facebook integration unavailable: " . $e->getMessage());
}

// Improve job posting creation with input validation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_job'])) {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token validation failed');
    }
    
    // Validate all required fields are present
    $required_fields = ['title', 'department', 'description', 'requirements', 'position'];
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            die('Missing required field: ' . $field);
        }
    }
    
    $title = filter_var(trim($_POST['title']), FILTER_SANITIZE_STRING);
    $department = filter_var(trim($_POST['department']), FILTER_SANITIZE_STRING);
    $description = filter_var(trim($_POST['description']), FILTER_SANITIZE_STRING);
    $requirements = filter_var(trim($_POST['requirements']), FILTER_SANITIZE_STRING);
    $position = filter_var(trim($_POST['position']), FILTER_SANITIZE_STRING);
    
    if (!in_array($department, ALLOWED_DEPARTMENTS, true)) {
        die('Invalid department');
    }
    
    // Insert into database with display_order
    $stmt = $conn->prepare("INSERT INTO job_postings (title, department, description, requirements, position) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $department, $description, $requirements, $position);
    
    if ($stmt->execute()) {
        $job_id = $stmt->insert_id;
        $_SESSION['flash_message'] = "Job posting created successfully!";
        
        // Handle Facebook posting if checkbox is checked
        if (isset($_POST['post_to_facebook']) && $_POST['post_to_facebook'] === 'on') {
            if ($facebook_available) {
                require_once 'facebook_functions.php';
                $jobData = [
                    'id' => $job_id,
                    'title' => $title,
                    'department' => $department,
                    'description' => $description,
                    'requirements' => $requirements
                ];
                
                // Add debug logging
                error_log("Attempting to post to Facebook: " . print_r($jobData, true));
                
                $result = postToFacebook($jobData);
                if (!$result['success']) {
                    error_log("Facebook posting error: " . $result['error']);
                    $_SESSION['flash_message'] = "Job created but failed to post to Facebook: " . $result['error'];
                } else {
                    $_SESSION['flash_message'] = "Job posting created and shared on Facebook successfully!";
                }
            } else {
                $_SESSION['flash_message'] = "Job created but Facebook sharing is temporarily unavailable";
            }
        }
        
        header('Location: recruitment.php');
        exit();
    } else {
        $_SESSION['flash_message'] = "Error creating job posting.";
    }
}

// Handle job posting updates and deletions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token validation failed');
    }

    // Add delete job handling
    if (isset($_POST['delete_job'])) {
        $job_id = filter_var($_POST['job_id'], FILTER_VALIDATE_INT);
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // First delete related job applications
            $stmt = $conn->prepare("DELETE FROM job_applications WHERE job_id = ?");
            $stmt->bind_param("i", $job_id);
            $stmt->execute();
            
            // Then delete the job posting
            $stmt = $conn->prepare("DELETE FROM job_postings WHERE id = ?");
            $stmt->bind_param("i", $job_id);
            $stmt->execute();
            
            // Renumber remaining job postings
            $stmt = $conn->prepare("SET @count = 0");
            $stmt->execute();
            
            $stmt = $conn->prepare("UPDATE job_postings 
                                  SET id = (@count:=@count+1) 
                                  ORDER BY created_at ASC");
            $stmt->execute();
            
            // Reset auto increment
            $stmt = $conn->prepare("ALTER TABLE job_postings AUTO_INCREMENT = 1");
            $stmt->execute();
            
            $conn->commit();
            $_SESSION['flash_message'] = "Job posting and related applications deleted successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            error_log("Error deleting job posting: " . $e->getMessage());
            $_SESSION['flash_message'] = "Error deleting job posting. Please try again.";
        }
        
        header('Location: recruitment.php');
        exit();
    }
    
    // Handle job update
    if (isset($_POST['update_job'])) {
        $job_id = filter_var($_POST['job_id'], FILTER_VALIDATE_INT);
        $title = htmlspecialchars(trim($_POST['title']));
        $department = htmlspecialchars(trim($_POST['department']));
        $description = htmlspecialchars(trim($_POST['description']));
        $requirements = htmlspecialchars(trim($_POST['requirements']));
        $position = htmlspecialchars(trim($_POST['position']));
        
        // Validate department
        $allowed_departments = ['IT', 'HR', 'Finance', 'Marketing', 'Operations'];
        if (!in_array($department, $allowed_departments)) {
            die('Invalid department');
        }
        
        $stmt = $conn->prepare("UPDATE job_postings SET title = ?, department = ?, 
                               description = ?, requirements = ?, position = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $title, $department, $description, $requirements, $position, $job_id);
        if ($stmt->execute()) {
            $_SESSION['flash_message'] = "Job posting updated successfully!";
            header('Location: recruitment.php');
            exit();
        } else {
            $_SESSION['flash_message'] = "Error updating job posting.";
        }
    }
}

// Move Facebook posting function to separate file
if ($facebook_available) {
    require_once 'facebook_functions.php';
}

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>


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
                        <a class="nav-link " href="employee.php">Employees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="payroll.php">Payroll</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="recruitment.php">Recruitment</a>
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
        Recruitment Management</h1>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Job Posting</h5>
                        <form method="POST" id="jobForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <input type="hidden" name="job_id" value="">
                            <div class="mb-3">
                                <label for="title" class="form-label">Job Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="department" class="form-label">Department</label>
                                <select class="form-select" name="department" id="department" onchange="updatePositions()" required>
                                    <?php foreach (ALLOWED_DEPARTMENTS as $dept): ?>
                                        <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="position" class="form-label">Position</label>
                                <select class="form-select" name="position" id="position" required>
                                    <!-- Options will be populated dynamically -->
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Job Description</label>
                                <textarea class="form-control" name="description" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="requirements" class="form-label">Requirements</label>
                                <textarea class="form-control" name="requirements" rows="3" required></textarea>
                            </div>
                           
                            <button type="submit" name="create_job" class="btn btn-primary">Create Job Posting</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Active Job Postings</h5>
                <table id="jobsTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Posted Date</th>
                            <th>Status</th>
                            <th>Applications</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM job_postings ORDER BY id ASC";
                        $result = $conn->query($query);
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr data-job-id='{$row['id']}' 
                                     data-description='" . htmlspecialchars($row['description']) . "' 
                                     data-requirements='" . htmlspecialchars($row['requirements']) . "'>";
                            echo "<td>{$row['id']}</td>";
                            echo "<td>{$row['title']}</td>";
                            echo "<td>{$row['department']}</td>";
                            echo "<td>{$row['position']}</td>";
                            echo "<td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>";
                            echo "<td>{$row['status']}</td>";
                            echo "<td>
                                    <a href='applications.php?job_id={$row['id']}' 
                                       class='btn btn-sm btn-info'>
                                        View Applications
                                    </a>
                                  </td>";
                            echo "<td>
                                    <button class='btn btn-sm btn-warning' onclick='editJob({$row['id']})'>
                                        Edit
                                    </button>
                                   
                                    <form method='POST' style='display: inline;' onsubmit='return confirmDelete()'>
                                        <input type='hidden' name='csrf_token' value='{$_SESSION['csrf_token']}'>
                                        <input type='hidden' name='job_id' value='{$row['id']}'>
                                        <button type='submit' name='delete_job' class='btn btn-sm btn-danger'>
                                            Delete
                                        </button>
                                         <button class='btn btn-sm btn-primary print-job' data-job-id='{$row['id']}'>
                                        Print
                                    </button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#jobsTable').DataTable();
            
            // Print job posting handler
            $('.print-job').on('click', function(e) {
                e.preventDefault();
                const jobId = $(this).data('job-id');
                printJobPosting(jobId);
            });
        });
        
        function printJobPosting(jobId) {
            const row = document.querySelector(`tr[data-job-id="${jobId}"]`);
            const jobData = {
                title: row.cells[1].textContent,
                department: row.cells[2].textContent,
                position: row.cells[3].textContent,
                description: row.dataset.description,
                requirements: row.dataset.requirements,
                date: row.cells[4].textContent
            };

            // Create print window
            const printWindow = window.open('', '_blank');
            const qrCodeUrl = `${window.location.origin}/hr/apply.php?job_id=${jobId}`;
            
            const printContent = `
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <title>Job Posting - ${jobData.title}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        .qr-code { margin: 20px 0; text-align: center; }
                        @media print { .no-print { display: none; } }
                    </style>
                </head>
                <body>
                    <h1>${jobData.title}</h1>
                    <div class="job-details">
                        <p><strong>Department:</strong> ${jobData.department}</p>
                        <p><strong>Position:</strong> ${jobData.position}</p>
                        <p><strong>Posted Date:</strong> ${jobData.date}</p>
                        <h3>Description:</h3>
                        <p>${jobData.description}</p>
                        <h3>Requirements:</h3>
                        <p>${jobData.requirements}</p>
                    </div>
                    <div class="qr-code" id="qrcode"></div>
                    <p>Scan QR code to apply</p>
                    <button class="no-print" onclick="window.print()">Print</button>
                </body>
                <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"><\/script>
                <script>
                    new QRCode(document.getElementById("qrcode"), "${qrCodeUrl}");
                <\/script>
                </html>
            `;
            
            printWindow.document.write(printContent);
        }

        
      async function editJob(jobId) {
            try {
                const row = document.querySelector(`tr[data-job-id="${jobId}"]`);
                
                // Update form for editing
                $('#jobForm input[name="job_id"]').val(jobId);
                $('#jobForm input[name="title"]').val(row.cells[1].textContent);
                
                const department = row.cells[2].textContent;
                $('#jobForm select[name="department"]').val(department);
                
                // Update positions dropdown and select the current position
                await updatePositions(); // Wait for positions to update
                $('#jobForm select[name="position"]').val(row.cells[3].textContent); // Changed index to 3 for position
                
                $('#jobForm textarea[name="description"]').val(row.dataset.description);
                $('#jobForm textarea[name="requirements"]').val(row.dataset.requirements);
                
                // Change form submit button
                $('button[name="create_job"]')
                    .text('Update Job Posting')
                    .attr('name', 'update_job');
                
                // Scroll to form
                $('#jobForm')[0].scrollIntoView({ behavior: 'smooth' });
            } catch (error) {
                console.error('Error:', error);
                alert('Error loading job details');
            }
        }
        
        function confirmDelete() {
            return confirm('Are you sure you want to delete this job posting?');
        }
        
        const positions = {
            'Farm Management': [
                'Farm Manager',
                'Assistant Farm Manager',
                'Farm Workers',
                'Veterinarian'
            ],
            'Production': [
                'Production Manager',
                'Hatchery Supervisor',
                'Poultry Technicians',
                'Broiler/Laying House Supervisor'
            ],
            'Feed and Nutrition': [
                'Nutritionist',
                'Feed Mill Manager',
                'Feed Technicians'
            ],
            'Processing and Packaging': [
                'Processing Manager',
                'Quality Assurance Supervisor',
                'Machine Operators',
                'Packers'
            ],
            'Quality Control': [
                'Quality Control Manager',
                'Quality Assurance Specialist',
                'Lab Technician',
                'Food Safety Inspector'
            ],
            'Sales and Marketing': [
                'Sales Manager',
                'Marketing Manager',
                'Sales Representative',
                'Marketing Coordinator'
            ],
            'Distribution and Logistics': [
                'Logistics Manager',
                'Warehouse Supervisor',
                'Fleet Coordinator',
                'Inventory Specialist'
            ],
            'Research and Development': [
                'R&D Manager',
                'Research Scientist',
                'Product Developer',
                'Lab Coordinator'
            ],
            'Human Resources': [
                'HR Manager',
                'HR Specialist',
                'Recruitment Coordinator',
                'Training Coordinator'
            ],
            'Finance and Accounting': [
                'Finance Manager',
                'Senior Accountant',
                'Financial Analyst',
                'Bookkeeper'
            ],
            'Information Technology': [
                'IT Manager',
                'Systems Administrator',
                'Network Engineer',
                'IT Support Specialist'
            ],
            'Compliance and Regulatory': [
                'Compliance Manager',
                'Compliance Officer',
                'Regulatory Specialist',
                'Documentation Coordinator'
            ],
            'Sustainability': [
                'Sustainability Manager',
                'Environmental Analyst',
                'Waste Management Specialist'
            ]
        };

        function updatePositions() {
            const department = document.getElementById('department').value;
            const positionSelect = document.getElementById('position');
            
            // Clear existing options
            positionSelect.innerHTML = '';
            
            // Add new options based on selected department
            if (positions[department]) {
                positions[department].forEach(position => {
                    const option = document.createElement('option');
                    option.value = position;
                    option.textContent = position;
                    positionSelect.appendChild(option);
                });
            }
        }

        // Call updatePositions on page load to populate initial values
        document.addEventListener('DOMContentLoaded', updatePositions);
    </script>