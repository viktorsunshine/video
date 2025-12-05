<?php
/**
 * Created by PhpStorm.
 * User: rus-1
 * Date: 15.10.2019
 * Time: 15:48
 */
header("content-type:text/html; charset=utf-8");
$text = $_GET["name"];



//$text = iconv('utf-8', 'cp1251', $text);
//error_reporting(E_ALL);
//ini_set('display_errors', 'on');
use setasign\Fpdi\Fpdi;


require_once('core/fpdf181/fpdf.php');
require_once('core/FPDI-2.2.0/src/autoload.php');
$pdf = new FPDI();

$pdf->AddPage();

$pdf->setSourceFile('certificate.pdf');
// import page 1
$tplIdx = $pdf->importPage(1);
//use the imported page and place it at point 0,0; calculate width and height
//automaticallay and ajust the page size to the size of the imported page
$pdf->useTemplate($tplIdx, 0, 0, 297, 190, true);

// now write some text above the imported page
$pdf->AddFont('Din','','PFDinDisplayPro-Medium.php');
$pdf->SetFont('Din', '', '32');
$pdf->SetTextColor(0,0,0);
//$pdf->SetRightMargin(0);
//set position in pdf document
$pdf->SetXY(57, 99);
//first parameter defines the line height
$pdf->Write(0, $text);
//force the browser to download the output
$pdf->Output('certificate-smm-episode-V.pdf', 'D');