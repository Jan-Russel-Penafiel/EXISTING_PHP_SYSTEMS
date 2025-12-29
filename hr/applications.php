<?php
require_once 'db.php';

// Add this new query to check for newly approved applications that haven't been processed
$query = "SELECT ja.*, jp.title as job_title, jp.department 
          FROM job_applications ja 
          LEFT JOIN job_postings jp ON ja.job_id = jp.id 
          WHERE ja.status = 'approved' AND ja.processed = 0
          ORDER BY ja.created_at DESC";
$newlyApproved = $conn->query($query);
if (!$newlyApproved) {
    die("Error fetching approved applications: " . $conn->error);
}

// Process newly approved applications
while ($application = $newlyApproved->fetch_assoc()) {
    try {
        // Start transaction
        $conn->begin_transaction();

        // Insert into employees table (added default salary)
        $insertEmployee = "INSERT INTO employees (name, email, department, position, join_date, salary) 
                          VALUES (?, ?, ?, ?, CURRENT_DATE(), ?)";
        $stmt = $conn->prepare($insertEmployee);
        $defaultSalary = 0; // You might want to set this based on position/department
        $stmt->bind_param("ssssd", 
            $application['name'],
            $application['email'],
            $application['department'],
            $application['job_title'],
            $defaultSalary
        );
        if (!$stmt->execute()) {
            throw new Exception("Error inserting employee: " . $stmt->error);
        }
        
        // Update application as processed
        $updateQuery = "UPDATE job_applications SET processed = 1 WHERE id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("i", $application['id']);
        if (!$updateStmt->execute()) {
            throw new Exception("Error updating application: " . $updateStmt->error);
        }

        // Commit transaction
        $conn->commit();

        // Close statements
        $stmt->close();
        $updateStmt->close();

    } catch (Exception $e) {
        $conn->rollback();
        error_log($e->getMessage());
        // Continue with next application instead of dying
        continue;
    }
}

// Add pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Update the main query with pagination
$query = "SELECT ja.*, jp.title as job_title, jp.department 
          FROM job_applications ja 
          LEFT JOIN job_postings jp ON ja.job_id = jp.id 
          ORDER BY ja.created_at DESC
          LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM job_applications";
$totalResults = $conn->query($countQuery)->fetch_assoc()['total'];
$totalPages = ceil($totalResults / $perPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Job Applications</h2>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Job Title</th>
                        <th>Department</th>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($row['created_at']))); ?></td>
                            <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $row['status'] === 'pending' ? 'warning' : 
                                    ($row['status'] === 'approved' ? 'success' : 'danger'); ?>">
                                    <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_application.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-primary">View</a>
                               
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 