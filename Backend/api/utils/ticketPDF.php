<?php
require('../../vendor/autoload.php');
require('fpdf/fpdf.php');
use chillerlan\QRCode\QRCode;

function generateTicketPDF($reservation) {
    $pdf = new FPDF();
    $pdf->AddPage();

    // Logo
    if (file_exists("../assets/logo.png")) {
        $pdf->Image("../assets/logo.png", 10, 6, 30);
    }

    // Titre
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,'Billet de Train',0,1,'C');
    $pdf->Ln(10);

    // Infos
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,10,"Nom du passager : " . $reservation['name'],0,1);
    $pdf->Cell(0,10,"Train : " . $reservation['train_name'],0,1);
    $pdf->Cell(0,10,"Numero : " . $reservation['train_number'],0,1);
    $pdf->Cell(0,10,"Date depart : " . $reservation['date'],0,1);
    $pdf->Cell(0,10,"Sieges : " . implode(", ", $reservation['seats']),0,1);

    // QR Code
    $qrData = "Train: ".$reservation['train_name']." | Passager: ".$reservation['name']." | Sieges: ".implode(", ", $reservation['seats']);
    $qrTemp = "../../tickets/qr_".time().".png";
    (new QRCode())->render($qrData, $qrTemp);
    $pdf->Image($qrTemp, 80, $pdf->GetY(), 50, 50);

    // Sauvegarde
    if (!is_dir("../../tickets")) {
        mkdir("../../tickets", 0777, true);
    }
    $filePath = "../../tickets/ticket_" . time() . ".pdf";
    $pdf->Output('F', $filePath);

    return $filePath;
}
