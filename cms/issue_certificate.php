<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all members for dropdown
$stmt = $conn->query("SELECT id, first_name, last_name FROM members ORDER BY first_name");
$members = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $certificate_type = $_POST['certificate_type'];
    $date_issued = $_POST['date_issued'];
    $location = $_POST['location'];
    $officiating_clergy = $_POST['officiating_clergy'];
    $witnesses = $_POST['witnesses'];
    $godparents = $_POST['godparents'];

    // Generate certificate based on type
    require_once 'includes/certificate_generator.php';
    $certificate_file = generateCertificate(
        $certificate_type,
        [
            'member_id' => $member_id,
            'date_issued' => $date_issued,
            'location' => $location,
            'officiating_clergy' => $officiating_clergy,
            'witnesses' => $witnesses,
            'godparents' => $godparents
        ]
    );

    $stmt = $conn->prepare("INSERT INTO certificates (member_id, certificate_type, date_issued, location, 
        officiating_clergy, certificate_file, witnesses, godparents) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    try {
        $stmt->execute([$member_id, $certificate_type, $date_issued, $location, 
            $officiating_clergy, $certificate_file, $witnesses, $godparents]);
        $_SESSION['success'] = "Certificate generated successfully!";
        header("Location: certificates.php");
        exit();
    } catch(PDOException $e) {
        $error = "Failed to generate certificate. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Certificate - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #722F37;
            --secondary-color: #B8860B;
            --accent-color: #D4AF37;
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                        url('assets/images/church-background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Lato', sans-serif;
        }

        .container {
            background: rgba(255, 255, 255, 0.97);
            padding: 2rem;
            border-radius: 15px;
            margin-top: 2rem;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
        }

        h3 {
            font-family: 'Cinzel', serif;
            color: var(--primary-color);
        }

        .card {
            border: none;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-bottom: 3px solid var(--accent-color);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), #8B0000);
            border: none;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #8B0000, var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(114, 47, 55, 0.3);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
        }

        .cross-decoration {
            text-align: center;
            margin-bottom: 2rem;
        }

        .cross-decoration::before {
            content: '✟';
            font-size: 2rem;
            color: var(--accent-color);
            display: block;
            margin-bottom: 1rem;
        }

        .scripture-quote {
            font-style: italic;
            text-align: center;
            color: #666;
            margin: 1.5rem 0;
            padding: 1rem;
            border-left: 3px solid var(--accent-color);
            background: rgba(216, 175, 55, 0.1);
        }

        .form-select, .form-control {
            border: 1px solid rgba(114, 47, 55, 0.2);
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(114, 47, 55, 0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="cross-decoration">
                    <h3>Issue New Certificate</h3>
                    <div class="scripture-quote">
                        "Let all things be done decently and in order." - 1 Corinthians 14:40
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="member_id" class="form-label">
                                    <i class="fas fa-user me-2"></i>Member
                                </label>
                                <select class="form-select" id="member_id" name="member_id" required>
                                    <option value="">Select Member</option>
                                    <?php foreach ($members as $member): ?>
                                        <option value="<?php echo $member['id']; ?>">
                                            <?php echo htmlspecialchars($member['first_name'] . ' ' . $member['last_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="certificate_type" class="form-label">
                                    <i class="fas fa-certificate me-2"></i>Certificate Type
                                </label>
                                <select class="form-select" id="certificate_type" name="certificate_type" required>
                                    <option value="baptism">Baptism</option>
                                    <option value="marriage">Marriage</option>
                                    <option value="confirmation">Confirmation</option>
                                    <option value="communion">First Communion</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="date_issued" class="form-label">
                                    <i class="fas fa-calendar-alt me-2"></i>Date Issued
                                </label>
                                <input type="date" class="form-control" id="date_issued" name="date_issued" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">
                                    <i class="fas fa-map-marker-alt me-2"></i>Location
                                </label>
                                <input type="text" class="form-control" id="location" name="location" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="officiating_clergy" class="form-label">
                                    <i class="fas fa-cross me-2"></i>Officiating Clergy
                                </label>
                                <input type="text" class="form-control" id="officiating_clergy" name="officiating_clergy" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="witnesses" class="form-label">
                                    <i class="fas fa-users me-2"></i>Witnesses
                                </label>
                                <textarea class="form-control" id="witnesses" name="witnesses" rows="2"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="godparents" class="form-label">
                                    <i class="fas fa-pray me-2"></i>Godparents
                                </label>
                                <textarea class="form-control" id="godparents" name="godparents" rows="2"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-certificate me-2"></i>Issue Certificate
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 