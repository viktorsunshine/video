<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 07.02.2017
 * Time: 18:30
 */
require "core/core.php";
ini_set('max_execution_time', 100000); //300 seconds = 5 minutes
$query = "DELETE FROM `docs`";
$results = DB::conn()->DELETE($query);
if ($results) {
    header("Location: docs");
}
else {
    header("Location: docs");
}
