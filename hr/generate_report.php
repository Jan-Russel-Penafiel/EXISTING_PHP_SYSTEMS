<?php
require('fpdf/fpdf.php');
include 'db.php';

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',15);
        $this->Cell(80);
        $this->Cell(30,10,'Employee Report',0,0,'C');
        $this->Ln(20);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',12);

// Fetch employee data
$stmt = $conn->prepare("SELECT name, department, role, hire_date FROM employees");
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
    $pdf->Cell(50,10,$row['name'],1);
    $pdf->Cell(40,10,$row['department'],1);
    $pdf->Cell(40,10,$row['role'],1);
    $pdf->Cell(40,10,$row['hire_date'],1);
    $pdf->Ln();
}

$pdf->Output();
?> 