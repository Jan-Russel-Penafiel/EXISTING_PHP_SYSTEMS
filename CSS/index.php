<?php include 'header.php'; ?>
<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'owner') {
    header("Location: login.php");
    exit();
}
?>

<div class="sari-sari-header text-center">
    <div class="container">
        <h1>Welcome to Sari-Sari Store Management System</h1>
        <p>Manage your store with ease and efficiency</p>
    </div>
</div>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card quick-stats-card">
                <div class="card-body">
                    <h5 class="card-title">Quick Stats</h5>
                    <p class="card-text">Total Products: <?php echo getTotalProducts($pdo); ?></p>
                    <p class="card-text">Today's Sales: <?php echo format_currency(getTodaySales($pdo)); ?></p>
                    <a href="reports.php" class="btn btn-primary">View Detailed Reports</a>
                </div>
            </div>
        </div>
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Recent Activities</h5>
                    <div class="activity-list">
                        <?php foreach (getRecentActivities($pdo) as $activity): ?>
                            <div class="activity-item">
                                <?php echo htmlspecialchars($activity); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
function getTotalProducts($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    return $stmt->fetchColumn();
}

function getTodaySales($pdo) {
    $stmt = $pdo->query("SELECT SUM(total) FROM sales WHERE DATE(created_at) = CURDATE()");
    return $stmt->fetchColumn() ?: 0;
}

function getRecentActivities($pdo) {
    $activities = [];
    $stmt = $pdo->query("SELECT 'Sale' as type, created_at, total as amount FROM sales 
                         UNION ALL 
                         SELECT 'New Product' as type, created_at, price as amount FROM products 
                         ORDER BY created_at DESC LIMIT 5");
    while ($row = $stmt->fetch()) {
        $activities[] = ucfirst($row['type']) . " of " . format_currency($row['amount']) . " on " . date('M j, Y', strtotime($row['created_at']));
    }
    return $activities;
}

include 'footer.php';
?>

