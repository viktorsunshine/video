<?php
require "core/core.php";
$fileName = "Видеозаписи smm5.xls";
$query = "SELECT * FROM `videos`";
$results = db::conn()->SELECT($query);
if ($results) {
    function filterData(&$str) {
        $str = preg_replace("/\t/", "\\t", $str);
        $str = preg_replace("/\r?\n/", "\\n", $str);
        if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"';
    }
    // headers for download
    header("Content-Disposition: attachment; filename=\"$fileName\"");
    header("Content-Type: application/x-excel; charset=windows-1251");
    header("Pragma: no-cache");
    header("Expires: 0");
    foreach($results as $result) {
        // filter data
        //array_walk($result, 'filterData');
        $v_id = $result["video_link"];
        $v_name = trim($result["name"]);
        $v_desc = trim($result["description"]);
        echo iconv('utf-8','windows-1251', $v_name)."\t";
        echo iconv('utf-8','windows-1251', $v_desc)."\t";
        echo $v_id."\n";
//        echo implode("\t", array_values($result)) . "\n";
    }
    exit;
}