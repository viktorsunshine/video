<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 08.02.2017
 * Time: 13:56
 */
if (!empty($_GET["name"]) || !empty($_GET["id"]) || $_GET["time"] != '0') {
    require "core/core.php";
    $name = $_GET["name"];
    $id = $_GET["id"];
    $description = $_GET["description"];
    $date = $_GET["date"];
    $time = $_GET["time"];
    $stream = $_GET["stream"];
    $query = "INSERT INTO `videos`(`name`, `description`, `video_link`, `date`,`time`,`stream`) 
    VALUES ('$name','$description','$id','$date','$time','$stream')";
    $result = DB::conn()->INSERT($query);

    if ($result) {
        $msg = "Видео добавлено";
        header("Location: videos?msg=$msg");
    }
    else {
        $msg = "Ошибка в добавлении видео";
        $msg_type="error";
        header("Location: videos?msg=$msg&msg_type=$msg_type");
    }
}
else {
    $msg = "Поля Имя и Id видеозаписи обязательны к заполнению! Выберите Время";
    $msg_type="error";
    header("Location: videos?msg=$msg&msg_type=$msg_type");
}