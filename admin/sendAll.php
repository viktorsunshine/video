<?php
if (isset($_POST["control"]) && !empty($_POST["control"]) && $_POST["control"]==1) {

    $listid = $_POST['listid'];

    require "core/core.php";
    $query = "SELECT * FROM `users`";
    $results = DB::conn()->SELECT($query);
    $i=0;
    $j=0;

    $users_array = [];

    foreach ($results as $result) {
        $surname = $result["surname"];
        $name = $result["name"];
        $mail = $result["email"];
        $password = $result["password"];

        if ( $name && $mail && $password ) {
      
          $user_array = array(
            "email" => $mail,
            "source" => 86707,
            "name" => $name.' '.$surname,
            "not_doi" => true, 
            "user_vars" => array( "pass" => $password )
          );
      
          array_push($users_array,$user_array);
        }

    }

$url = "https://mailganer.com/api/v2/emails/";
    
$headers = array(
   "Authorization: CodeRequest 1c93c2d78f95d6d2d36aa06fdae48787",
   "Content-Type: application/json"
);
 
$data = json_encode( $users_array );

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_CUSTOMREQUEST,'POST'); 
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers); 

curl_exec($curl); 
curl_close($curl);

}

$reply = array(
    "msg"=>"Пользователи успешно экспортированы в список «Суровый Питерский SMM 2022 - Доступ к видеозаписям» mailgainer",
    "msg_type"=>"success"
);

echo json_encode($reply);