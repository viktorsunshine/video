<?php
/**
 * Created by PhpStorm.
 * User: rus-1
 * Date: 15.10.2019
 * Time: 15:48
 */
header("content-type:text/html; charset=utf-8");
$email = htmlspecialchars( stripcslashes($_POST["name"]));
$name2 = htmlspecialchars( stripcslashes($_POST["name2"]));

//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$res = [];
use setasign\Fpdi\Fpdi;
require_once('core/fpdf181/fpdf.php');
require_once('core/FPDI-2.2.0/src/autoload.php');

if(filter_var($email, FILTER_VALIDATE_EMAIL)){
    require "core/core.php";
    $query = "SELECT * FROM `users` WHERE `email` = '$email' LIMIT 1";
    $result = DB::conn()->SELECT($query);
    if($result) {
        $mail = $result[0]["email"];
        $pdf = new FPDI();
        $pdf->AddPage();
        $pdf->setSourceFile('certificate.pdf');
// import page 1
        $tplIdx = $pdf->importPage(1);
//use the imported page and place it at point 0,0; calculate width and height
//automaticallay and ajust the page size to the size of the imported page
        $pdf->useTemplate($tplIdx, 0, 0, 297, 220, true);

// now write some text above the imported page
        $pdf->AddFont('Din','','PFDinDisplayPro-Medium.php');
        $pdf->SetFont('Din', '', '32');
        $pdf->SetTextColor(27,31,36);
//$pdf->SetRightMargin(0);
//set position in pdf document
        $pdf->SetXY(110, 100.5);
//first parameter defines the line height
        $text =  md5($mail); 
//force the browser to download the output
        //$ui = uniqid();
        $pdf->Write(0, $name2);
        $url = $pdf->Output('pdf/'.$text.'_certificate.pdf', 'F');
        $res = [
            "type" => "success",
            "url"  => 'pdf/'.$text.'_certificate.pdf'
        ];
    }
    else {
        $res = [
            "type" => "error",
            "msg" => "E-mail не найден"
        ];
    }
}

echo json_encode($res);

