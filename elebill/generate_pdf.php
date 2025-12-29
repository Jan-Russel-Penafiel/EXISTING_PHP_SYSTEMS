<?php
require_once('tcpdf/tcpdf.php');
include('db_connection.php');

// Get customer data (for demonstration, we're fetching the last inserted record)
$sql = "SELECT * FROM customers ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Create PDF
$pdf = new TCPDF();
$pdf->AddPage();

// Set title
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Electric Bill', 0, 1, 'C');

// Customer details
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, 'Customer Name: ' . $row['name'], 0, 1);
$pdf->Cell(0, 10, 'Customer Address: ' . $row['address'], 0, 1);

// Bill details
$pdf->Cell(0, 10, 'Units Consumed: ' . $row['units_consumed'], 0, 1);
$pdf->Cell(0, 10, 'Bill Amount: $' . number_format($row['bill_amount'], 2), 0, 1);
$pdf->Cell(0, 10, 'Payment Status: ' . $row['payment_status'], 0, 1);
$pdf->Cell(0, 10, 'Payment Amount: $' . number_format($row['payment_amount'], 2), 0, 1);

// Output PDF
$pdf->Output('bill_' . $row['id'] . '.pdf', 'I');
?>
