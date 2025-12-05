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
    $query = "DELETE FROM `users` WHERE `id` = '$id'";
    $result = DB::conn()->DELETE($query);

    if ($result) {
        $msg = "Пользователь удален";
        header("Location: index.php?msg=$msg");
    }
    else {
        $msg = "Что-то пошло не так!";
        $msg_type="error";
        header("Location: index.php?msg=$msg&msg_type=$msg_type");
    }
}
else {
    $msg = "Что-то пошло не так!";
    $msg_type="error";
    header("Location: index.php?msg=$msg&msg_type=$msg_type");
}