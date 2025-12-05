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
                //print_r($Row[2]);
                //if ($Row[15]=="оплачено"){
//                    $surname = trim($Row[1]);
//                    $name = trim($Row[0]);
//                    $email = trim($Row[2]);
//                    if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
//                        $password = generatePassword(8);
//                        $hash = hash("md5",$email.$password);
//                        $query = "INSERT INTO `users` (`name`,`surname`,`email`,`password`,`hash`,`access`) VALUES
//                                ('$name','$surname','$email','$password','$hash','$access')";
//                        $result = DB::conn()->INSERT($query);
//                        $i++;
//                    }
                if(trim($Row[0]!= "Имя спикера") && !empty($Row[0])) {

                    $name = trim($Row[3]);
                    $description = trim($Row[4]);
                    $id = trim($Row[5]);
                    $pres_link = trim($Row[6]);
                    $date = trim($Row[0]);
                    $time = trim($Row[1]);
                    $stream = trim($Row[2]);
                    $query = "INSERT INTO `videos`(`name`, `description`, `video_link`, `date`,`time`,`stream`,`pres_link`) 
                                VALUES ('$name','$description','$id','$date','$time','$stream','$pres_link')";
                    $result = DB::conn()->INSERT($query);
                }
            }
            //echo "$i успешно добавлено";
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



