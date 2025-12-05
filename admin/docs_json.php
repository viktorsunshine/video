<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 08.02.2017
 * Time: 13:56
 */

require "core/core.php";
$query = "SELECT * FROM `docs` ORDER BY `day` DESC";

$docs = DB::conn()->SELECT($query);
if($docs) {
    echo json_encode($docs);
}
else echo "error";