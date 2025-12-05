<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 16.02.2017
 * Time: 12:43
 */
if (!empty($_POST["data"]) && $_SERVER["REQUEST_METHOD"]=="POST") {
    require "core/core.php";
    $hash = $_POST["data"];
    $log = $_POST["log"];
    $query = "SELECT * FROM `users` WHERE `hash` = '$hash' AND `log`='$log' LIMIT 1";
    $result = DB::conn()->SELECT($query);
    if ($result) {
        if ($log == $result[0]["log"]) {
            $date = date("Y-m-d H:i:s");
            $query = "UPDATE `users` SET `date`='$date' WHERE `hash` = '$hash' AND `log`='$log'";
            $result = DB::conn()->UPDATE($query);
            if ($result) {
                $reply = array(
                    "msg" => "Все ок",
                    "msg_type" => "success"
                );
            }
            else {
                $reply = array(
                    "msg" => "Что то пошло не так",
                    "msg_type" => "error"
                );
            }
        }
        else {
            $reply = array(
                "msg" => "вход выполенен на другом устройстве",
                "msg_type" => "error"
            );
        }
    }
    else {
        $reply = array(
            "msg" => "нет досутпов для просмотра",
            "msg_type" => "error"
        );
    }
}
else {
    $reply = array(
        "msg" => "нет досутпов для просмотра",
        "msg_type" => "error"
    );
}

echo  json_encode($reply);