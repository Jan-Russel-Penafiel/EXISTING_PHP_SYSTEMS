<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: certificates.php");
    exit();
}

$cert_id = $_GET['id'];

// Fetch certificate details with member information
$stmt = $conn->prepare("
    SELECT c.*, m.first_name, m.last_name 
    FROM certificates c 
    JOIN members m ON c.member_id = m.id 
    WHERE c.id = ?
");
$stmt->execute([$cert_id]);
$certificate = $stmt->fetch();

if (!$certificate) {
    header("Location: certificates.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Certificate - Church Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Great+Vibes&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #f5f5f5;
            background-image: linear-gradient(45deg, #f5f5f5 25%, #fafafa 25%, #fafafa 50%, #f5f5f5 50%, #f5f5f5 75%, #fafafa 75%, #fafafa 100%);
            background-size: 40px 40px;
        }
        .certificate-container {
            border: 2px solid #8b7355;
            padding: 30px;
            margin: 20px auto;
            max-width: 800px;
            min-height: 1056px;
            width: 816px;
            background-color: #fff;
            box-shadow: 0 0 30px rgba(0,0,0,0.15);
            position: relative;
            font-family: 'Cormorant Garamond', serif;
        }
        .certificate-container::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
            border: 1px solid #8b7355;
        }
        .certificate-container::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><text x="50%" y="50%" font-size="20" text-anchor="middle" dy=".35em" font-family="serif" fill="rgba(139,115,85,0.1)">✟</text></svg>');
            opacity: 0.1;
            pointer-events: none;
        }
        .certificate-header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }
        .certificate-header::after {
            content: '';
            display: block;
            width: 60%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #8b7355, transparent);
            margin: 20px auto;
        }
        .certificate-header h2 {
            font-size: 2.5rem;
            color: #2c1810;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 1px 1px 1px rgba(0,0,0,0.1);
        }
        .certificate-content {
            margin: 20px 0;
            line-height: 1.8;
            font-size: 1.2rem;
            position: relative;
            z-index: 1;
        }
        .intro-text {
            font-family: 'Great Vibes', cursive;
            font-size: 1.6rem;
            color: #2c1810;
            margin-bottom: 15px;
        }
        .recipient-name {
            font-size: 2.2rem;
            color: #2c1810;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
            font-family: 'Great Vibes', cursive;
            text-shadow: 1px 1px 1px rgba(0,0,0,0.1);
        }
        .details-text {
            margin: 20px 0;
            color: #333;
            text-align: center;
        }
        .signature-section {
            margin-top: 60px;
            text-align: center;
            position: relative;
        }
        .signature-section::before {
            content: '';
            display: block;
            width: 40%;
            height: 1px;
            background: linear-gradient(90deg, transparent, #8b7355, transparent);
            margin: 20px auto;
        }
        .signature-title {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 10px;
        }
        .signature-name {
            font-family: 'Great Vibes', cursive;
            font-size: 2rem;
            color: #2c1810;
        }
        .corner-decoration {
            position: absolute;
            width: 50px;
            height: 50px;
            border: 2px solid #8b7355;
        }
        .top-left { top: 20px; left: 20px; border-right: none; border-bottom: none; }
        .top-right { top: 20px; right: 20px; border-left: none; border-bottom: none; }
        .bottom-left { bottom: 20px; left: 20px; border-right: none; border-top: none; }
        .bottom-right { bottom: 20px; right: 20px; border-left: none; border-top: none; }
        .action-buttons {
            margin: 30px 0 50px 0;
        }
        .action-buttons .btn {
            padding: 12px 35px;
            margin: 0 15px;
            font-size: 1.1rem;
            border-radius: 30px;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background-color: #8b7355;
            border-color: #8b7355;
        }
        .btn-primary:hover {
            background-color: #2c1810;
            border-color: #2c1810;
            transform: translateY(-2px);
        }
        @media print {
            @page {
                size: letter;
                margin: 0;
            }
            body { 
                background: none;
                margin: 0;
                padding: 0;
            }
            .certificate-container { 
                box-shadow: none;
                margin: 0;
                padding: 30px;
                width: 100%;
                min-height: 80vh;
            }
            .action-buttons { 
                display: none; 
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="certificate-container">
            <div class="corner-decoration top-left"></div>
            <div class="corner-decoration top-right"></div>
            <div class="corner-decoration bottom-left"></div>
            <div class="corner-decoration bottom-right"></div>
            
            <div class="certificate-header">
                <h2>Certificate of <?php echo ucfirst(htmlspecialchars($certificate['certificate_type'])); ?></h2>
            </div>
            
            <div class="certificate-content">
                <p class="text-center intro-text">This is to certify that</p>
                <h3 class="recipient-name"><?php echo htmlspecialchars($certificate['first_name'] . ' ' . $certificate['last_name']); ?></h3>
                
                <p class="details-text">Received the sacrament of <?php echo ucfirst(htmlspecialchars($certificate['certificate_type'])); ?></p>
                <p class="details-text">On the <?php echo date('jS \d\a\y \of F Y', strtotime($certificate['date_issued'])); ?></p>
                <p class="details-text">At <?php echo htmlspecialchars($certificate['location']); ?></p>
                
                <?php if ($certificate['godparents']): ?>
                    <p class="details-text">Godparents: <?php echo htmlspecialchars($certificate['godparents']); ?></p>
                <?php endif; ?>
                
                <?php if ($certificate['witnesses']): ?>
                    <p class="details-text">Witnesses: <?php echo htmlspecialchars($certificate['witnesses']); ?></p>
                <?php endif; ?>
                
                <div class="signature-section">
                    <p class="signature-title">Officiated by</p>
                    <p class="signature-name"><?php echo htmlspecialchars($certificate['officiating_clergy']); ?></p>
                </div>
            </div>
        </div>
        
        <div class="text-center action-buttons">
            <a href="certificates.php" class="btn btn-secondary">Back to Certificates</a>
            <button onclick="window.print()" class="btn btn-primary">Print Certificate</button>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 