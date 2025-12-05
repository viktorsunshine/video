<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 08.02.2017
 * Time: 13:56
 */

if (isset($_GET["id"]) && !empty($_GET["id"])) {
    require "core/core.php";
    $id = $_GET["id"];
    $query = "DELETE FROM `videos` WHERE `id` = '$id'";
    $result = DB::conn()->DELETE($query);

    if ($result) {
        $msg = "Видеозапись успешно удалена";
        header("Location: videos?msg=$msg");
    }
    else {
        $msg = "Что-то пошло не так!";
        $msg_type="error";
        header("Location: videos?msg=$msg&msg_type=$msg_type");
    }
}
else {
    $msg = "Что-то пошло не так!";
    $msg_type="error";
    header("Location: videos?msg=$msg&msg_type=$msg_type");
}