<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 16.02.2017
 * Time: 12:43
 */


require "core/core.php";
$hash = $_COOKIE["hash"];
$log = $_COOKIE["log"];

$date= strtotime(date("Y-m-d H:i:s"));
$date =  date("Y-m-d H:i:s",strtotime("-2 minutes", $date));
//echo "$date";

$query = "UPDATE `users` SET `date`='$date' WHERE `hash`='$hash' AND `log`='$log'";
$result = DB::conn()->UPDATE($query);
if ($result) {
	setcookie("hash",'',"0","/");
	setcookie("log",'',"0","/");
    header("Location: ../login");
}
else {
    header("Location: ../login?tt=неудача");
}

