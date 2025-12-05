<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require 'vendor/autoload.php';

ini_set('default_charset', '');
mb_http_output('pass');
mb_detect_order(["UTF-8"]);

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
 

require "core/core.php";
$query = "SELECT * FROM `users`";
$results = DB::conn()->SELECT($query);

$spreadsheet = new Spreadsheet();
$spreadsheet->removeSheetByIndex(0); 
$sheet = new Worksheet($spreadsheet, 'Пользователи'); 
$spreadsheet->addSheet($sheet,0);
$sheet = $spreadsheet->getSheet(0);
$sheet->setCellValue('A1', 'Email')->setCellValue('B1', 'Name')->setCellValue('C1', 'pass');

$count = 1;
foreach ($results as $user ) {
$count++;

$user_name = mb_convert_encoding($user['name'].' '.$user['surname'], 'UTF-8');
$user_name = mb_convert_encoding($user_name, "UTF-8");
$user_mail = $user['email'];
$user_pass = $user['password']; 

  if ( $user_name == '' || $user_name == ' ' ) {
    $user_name = $user_mail;
  }

  $sheet->setCellValue('A'.$count, $user_mail)->setCellValue('B'.$count, $user_name)->setCellValue('C'.$count, $user_pass);

}

$writer = new Csv($spreadsheet);
 
$writer->save('users.csv');?> 

<?php echo '<a href="users.csv" target="_blank">Скачать обновленный файл</a>';?>