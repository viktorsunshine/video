<?php
/**
 * Created by PhpStorm.
 * User: rus-1
 * Date: 25.10.2019
 * Time: 13:17
 */

require "core/core.php";
$query = "SELECT * FROM `videos`";
$result = DB::conn()->SELECT($query);
echo json_encode($result);