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

            if(isset($_POST["access"])) {
                $access = 1;
            }
            else {
                $access = 0;
            }

            foreach ($Reader as $Row) {
                //print_r($Row[2]);
                //if ($Row[15]=="оплачено"){ 
                    $name = trim($Row[1]);
                    $email = trim(strtolower($Row[0]));
                    if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        // $password = trim($Row[2]);
                        $password = generatePassword(8);
                        $hash = hash("md5",$email.$password);
                        $query = "INSERT INTO `users` (`name`,`email`,`password`,`hash`) VALUES 
                                ('$name','$email','$password','$hash')";
                        $result = DB::conn()->INSERT($query);
                        $i++;
                    }

                //}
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



