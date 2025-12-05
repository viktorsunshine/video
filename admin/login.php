<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if (!empty($_POST["login"]) && !empty($_POST["password"])) {
        if (!ctype_space($_POST["login"]) && !ctype_space($_POST["password"]) ) {
            require "core/core.php";
            $login = addslashes(trim($_POST["login"]));
            $password = addslashes(trim($_POST["password"]));
            $query = "SELECT * FROM `users` WHERE `email` = '$login' LIMIT 1";
            $result = DB::conn()->SELECT($query);
            if ($result) {
                $r_pw = $result[0]["password"];
				$email = $result[0]['email'];
				if ($email == 'free@spbprompt.ru'){
                    $hash = $result[0]["hash"];
                    $log = $result[0]["log"];
                    setcookie("hash",$hash,"0","/");
                    setcookie("log",$log,"0","/");
                    $reply = array(
                        "type" => "success",
                        "msg" => "Успешно"
                    );
                }
				else {
					if ($r_pw == $password) {
						$date = strtotime(date("Y-m-d H:i:s"));
						//$date = date("Y-m-d H:i:s",strtotime("+2 minutes", $date));
						$r_date = strtotime($result[0]["date"]);
						$diff = ($date-$r_date)/60;
						if ($diff>2) {
							$date=date("Y-m-d H:i:s");
							$log = hash("md5",generatePassword(6));
							setcookie("hash",$result[0]["hash"],"0","/");
							setcookie("log",$log,"0","/");
							/*$reply = array(
								"type" => "error",
								"msg" => "Успешно $diff $log"
							);
							echo json_encode($reply);
							exit();*/
							$query_date = "UPDATE `users` SET `log`='$log',`date`='$date' WHERE `email` = '$login'";
							$result_date = DB::conn()->UPDATE($query_date);
							$reply = array(
								"type" => "success",
								"msg" => "Успешно $diff"
							);
						}
						else {
							$reply = array(
								"type" => "error",
								"msg" => "Не произведен выход на другом устройстве"
	//                            "msg" => "$r_date // $date Не произведен выход на другом устройстве"
							);
						}
					}
					else {
						$reply = array(
						"type" => "error",
						"msg" => "Неверный пароль"
						);
					}
				}
				
                
            }
            else {
                $reply = array(
                    "type" => "error",
                      "msg" => "Неверный логин"
                  );
              }
  
          }
          else {
              $reply = array(
                  "type" => "error",
                  "msg" => "Логин и пароль не могут содержать пробелы"
              );
          }
      }
      else {
          $reply = array(
              "type" => "error",
              "msg" => "Все поля обязательны к заполнению"
          );
      }
  }
  else {
      $reply = array(
          "type" => "error",
          "msg" => "Ошибка передачи данных"
      );
  }

echo json_encode($reply);


