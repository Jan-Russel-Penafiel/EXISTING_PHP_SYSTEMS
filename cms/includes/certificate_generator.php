<?php

function generateCertificate($certificateType, $data) {
    // Create certificates directory with absolute path
    $certificateDir = __DIR__ . '/../certificates';
    if (!file_exists($certificateDir)) {
        mkdir($certificateDir, 0777, true);
    }

    // Generate unique filename with absolute path
    $filename = $certificateDir . '/' . uniqid($certificateType . '_') . '.pdf';
    
    // Store relative path for database
    $relativeFilename = 'certificates/' . basename($filename);

    // Require TCPDF library (you'll need to install this)
    require_once('vendor/tecnickcom/tcpdf/tcpdf.php');

    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Set document information
    $pdf->SetCreator('Church Management System');
    $pdf->SetAuthor('Church Name');
    $pdf->SetTitle(ucfirst($certificateType) . ' Certificate');

    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Add a page
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('times', '', 12);

    // Get member details from database
    global $conn;
    $stmt = $conn->prepare("SELECT first_name, last_name FROM members WHERE id = ?");
    $stmt->execute([$data['member_id']]);
    $member = $stmt->fetch();

    // Certificate content
    $html = '<h1 style="text-align:center;">' . ucfirst($certificateType) . ' Certificate</h1>';
    $html .= '<p style="text-align:center;">This is to certify that</p>';
    $html .= '<h2 style="text-align:center;">' . htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) . '</h2>';
    $html .= '<p style="text-align:center;">received the sacrament of ' . ucfirst($certificateType) . '</p>';
    $html .= '<p style="text-align:center;">on ' . date('F j, Y', strtotime($data['date_issued'])) . '</p>';
    $html .= '<p style="text-align:center;">at ' . htmlspecialchars($data['location']) . '</p>';
    $html .= '<p style="text-align:center;">Officiated by: ' . htmlspecialchars($data['officiating_clergy']) . '</p>';

    if (!empty($data['witnesses'])) {
        $html .= '<p style="text-align:center;">Witnesses: ' . htmlspecialchars($data['witnesses']) . '</p>';
    }

    if (!empty($data['godparents'])) {
        $html .= '<p style="text-align:center;">Godparents: ' . htmlspecialchars($data['godparents']) . '</p>';
    }

    // Output HTML content
    $pdf->writeHTML($html, true, false, true, false, '');

    // Save PDF to file using absolute path
    $pdf->Output($filename, 'F');

    // Return the relative filename for database storage
    return $relativeFilename;
} 