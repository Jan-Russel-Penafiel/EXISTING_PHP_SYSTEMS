<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$report_type = isset($_GET['type']) ? $_GET['type'] : 'interviews';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-01');
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');

function generateReport($type, $date_from, $date_to) {
    global $conn;
    
    switch($type) {
        case 'interviews':
            $stmt = $conn->prepare("
                SELECT 
                    i.*,
                    u.username as applicant_name,
                    j.title as job_title,
                    s.username as interviewer_name
                FROM interviews i
                JOIN applications a ON i.application_id = a.application_id
                JOIN users u ON a.applicant_id = u.user_id
                JOIN job_posts j ON a.job_id = j.job_id
                LEFT JOIN users s ON i.interviewer_id = s.user_id
                WHERE i.schedule_date BETWEEN ? AND ?
                ORDER BY i.schedule_date DESC
            ");
            break;
            
        case 'applications':
            $stmt = $conn->prepare("
                SELECT 
                    a.*,
                    u.username as applicant_name,
                    j.title as job_title,
                    COUNT(i.interview_id) as interview_count
                FROM applications a
                JOIN users u ON a.applicant_id = u.user_id
                JOIN job_posts j ON a.job_id = j.job_id
                LEFT JOIN interviews i ON a.application_id = i.application_id
                WHERE a.created_at BETWEEN ? AND ?
                GROUP BY a.application_id
                ORDER BY a.created_at DESC
            ");
            break;
            
        case 'hiring':
            $stmt = $conn->prepare("
                SELECT 
                    a.*,
                    u.username as applicant_name,
                    j.title as job_title,
                    h.username as approved_by
                FROM applications a
                JOIN users u ON a.applicant_id = u.user_id
                JOIN job_posts j ON a.job_id = j.job_id
                LEFT JOIN users h ON a.head_approved_by = h.user_id
                WHERE a.head_approval_status = 'approved'
                AND a.head_approved_at BETWEEN ? AND ?
                ORDER BY a.head_approved_at DESC
            ");
            break;
    }
    
    $stmt->execute([$date_from, $date_to]);
    return $stmt->fetchAll();
}

$report_data = generateReport($report_type, $date_from, $date_to);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="nav-menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="manage_jobs.php">Manage Jobs</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="reports.php">Reports</a>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="dashboard">
        <h2>Generate Reports</h2>
        
        <!-- Report Filters -->
        <div class="report-filters">
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label>Report Type:</label>
                    <select name="type">
                        <option value="interviews" <?php echo $report_type == 'interviews' ? 'selected' : ''; ?>>
                            Interview Schedule Report
                        </option>
                        <option value="applications" <?php echo $report_type == 'applications' ? 'selected' : ''; ?>>
                            Applications Report
                        </option>
                        <option value="hiring" <?php echo $report_type == 'hiring' ? 'selected' : ''; ?>>
                            Hiring Report
                        </option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Date From:</label>
                    <input type="date" name="date_from" value="<?php echo $date_from; ?>">
                </div>
                
                <div class="form-group">
                    <label>Date To:</label>
                    <input type="date" name="date_to" value="<?php echo $date_to; ?>">
                </div>
                
                <button type="submit" class="btn-generate">Generate Report</button>
            </form>
            
            <div class="export-buttons">
                <button onclick="exportToPDF()" class="btn-export">Export to PDF</button>
                <button onclick="exportToExcel()" class="btn-export">Export to Excel</button>
            </div>
        </div>
        
        <!-- Report Content -->
        <div class="report-content">
            <?php if ($report_type == 'interviews'): ?>
                <?php include 'reports/interview_report.php'; ?>
            <?php elseif ($report_type == 'applications'): ?>
                <?php include 'reports/application_report.php'; ?>
            <?php else: ?>
                <?php include 'reports/hiring_report.php'; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="../js/report_export.js"></script>
</body>
</html> 