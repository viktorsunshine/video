<?php
ini_set('max_execution_time', 100000); //300 seconds = 5 minutes
if (!empty($_FILES)) {
    $fileType = $_FILES['file']['type'];
    if ($_FILES['file']['error']==0) {
        $fileName = $_FILES['file']['name'];
        $ext_array = array('xlsx','xls');
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($ext,$ext_array)) {
            $upload_file = 'file.'.$ext;
            move_uploaded_file($_FILES["file"]["tmp_name"], $upload_file);
            require "core/core.php";
            require('core/excel/php-excel-reader/excel_reader2.php');
            require('core/excel/SpreadsheetReader.php');
            $Reader = new SpreadsheetReader($upload_file);
            $i=0;

            foreach ($Reader as $Row) {
                if(trim($Row[0]!= "день (1, 2 ,3)") && !empty($Row[0])) {
                    $day = trim($Row[0]);
                    $time = trim($Row[1]);
                    $stream = trim($Row[2]);
                    $speaker = trim($Row[3]);
                    $info = trim($Row[4]);
                    $src = trim($Row[5]);

                    $query = "INSERT INTO `docs`(`day`,`time`,`stream`,`speaker`,`info`,`src`)
                                VALUES ('$day','$time','$stream','$speaker','$info','$src')";
                    $result = DB::conn()->INSERT($query);
                }
            }
            echo "success";
            unlink($upload_file);
        }
        else {
            echo "Файл имеет неправильный формат";
        }
    }
    else {
        echo "Что то пошло не так";
    }
}
else {
    echo "Ошибка";
}



