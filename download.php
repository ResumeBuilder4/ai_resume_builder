<?php

include 'db.php';

require('fpdf/fpdf.php');

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',16);

$result = mysqli_query($conn,"SELECT * FROM resumes ORDER BY id DESC LIMIT 1");

$row = mysqli_fetch_assoc($result);

$pdf->Cell(200,10,'Resume',0,1,'C');

$pdf->Ln(10);

$pdf->Cell(50,10,'Name: '.$row['name'],0,1);

$pdf->Cell(50,10,'Email: '.$row['email'],0,1);

$pdf->MultiCell(0,10,'Skills: '.$row['skills']);

$pdf->MultiCell(0,10,'Education: '.$row['education']);

$pdf->Output();

?>