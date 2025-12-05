<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 08.02.2017
 * Time: 13:56
 */
if (isset($_GET["mail"]) && !empty($_GET["mail"])) {
    require "core/core.php";
    $name = $_GET["name"];
    $surname = $_GET["surname"];
    $mail = trim($_GET["mail"]);
    $password = trim($_GET["password"]);
    $hash = hash("md5",$mail.$password);
    if(isset($_GET["access"])) {
        $access = 1;
    }
    else {
        $access = 0;
    }
    $query = "INSERT INTO `users` (`name`,`surname`,`email`,`password`,`hash`,`access`) VALUES 
                        ('$name','$surname','$mail','$password','$hash','$access')";
    $result = DB::conn()->INSERT($query);

    if ($result) {
        $msg = "Пользваотель добавлен";
        header("Location: index.php?msg=$msg");
    }
    else {
        $msg = "Пользователь с таким e-mail уже существует";
        $msg_type="error";
        header("Location: index.php?msg=$msg&msg_type=$msg_type");
    }
}
else {
    $msg = "Что-то пошло не так!";
    $msg_type="error";
    header("Location: index.php?msg=$msg&msg_type=$msg_type");
}