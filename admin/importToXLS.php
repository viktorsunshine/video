<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 16.02.2017
 * Time: 19:40
 */
//$val = "aaa";
//header('Content-Type: text/html; charset=windows-1251');
//header('P3P: CP="NOI ADM DEV PSAi COM NAV OUR OTRo STP IND DEM"');
//header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
//header('Cache-Control: no-store, no-cache, must-revalidate');
//header('Cache-Control: post-check=0, pre-check=0', FALSE);
//header('Pragma: no-cache');
//header('Content-transfer-encoding: binary');
//header('Content-Disposition: attachment; filename=list.xls');
//header('Content-Type: application/x-unknown');
//
//echo<<<HTML
//<table border="1">
//<tr><td>
//htmlentities(iconv("utf-8", "windows-1251", $val),ENT_QUOTES, "cp1251"));
//</td></tr>
//</table>
//HTML;

require "core/core.php";
$filename = "excelfilename";
$file_ending = "xls";
//header info for browser
header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=$filename.xls");
header("Pragma: no-cache");
header("Expires: 0");
/*******Start of Formatting for Excel*******/
//define separator (defines columns in excel & tabs in word)

$query = "SELECT `email` FROM `users`";
$results = DB::conn()->SELECT($query);
$sep = "\t"; //tabbed character
//start of printing column names as names of MySQL fields
//for ($i = 0; $i < ($result); $i++) {
//    echo mysqli_fetch_field_direct($result,$i) . "\t";
//}
//print("\n");
//end of printing column names
//start while loop to get data
//while($row = mysqli_fetch_row($result))
//{
//    $schema_insert = "";
//    for($j=0; $j<count($result);$j++)
//    {
//        if(!isset($result[$j][0]))
//            $schema_insert .= "NULL".$sep;
//        elseif ($result[$j][0] != "")
//            $schema_insert .= "$result[$j][0]".$sep;
//        else
//            $schema_insert .= "".$sep;
//    }

foreach ($results as $result) {
    if(!isset($result[0]))
        $schema_insert .= "NULL".$sep;
    elseif ($result[0] != "")
        $schema_insert .= "$result[0]".$sep;
    else
        $schema_insert .= "".$sep;
}
    $schema_insert = str_replace($sep."$", "", $schema_insert);
    $schema_insert = preg_replace("/\r\n|\n\r|\n|\r/", " ", $schema_insert);
    $schema_insert .= "\t";
    print(trim($schema_insert));
    print "\n";
//}