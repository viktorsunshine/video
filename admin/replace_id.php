<?php
ini_set('max_execution_time', 100000); //300 seconds = 5 minutes
require "core/core.php";
$ids = file_get_contents("webking_integros_vimeo_migration.json");
$ids = json_decode($ids,true);
$i=0;
foreach($ids["replace_links"] as $id) {
    $id_v = $id["vimeo_id"];
    $query = "SELECT `id` FROM `videos` WHERE `video_link`='$id_v' LIMIT 1";	
    $result = DB::conn()->SELECT($query);
    if($result) {
        $id_n = $id["integros_id"];
        $id_fv = $result[0]["id"];		
		$query_upd = "UPDATE `videos` SET `video_link`='$id_n' WHERE `id` = '$id_fv'";
        $r_query_upd = DB::conn()->UPDATE($query_upd);
        if($r_query_upd) {
			$i++;
        }
    }
}
echo $i;