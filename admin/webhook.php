<?php
$data = file_get_contents("php://input");
$res = json_decode($data, true);
file_put_contents("log.txt", $data."\n", FILE_APPEND);
require "core/core.php";
if($res) {
    foreach($res as $item) {
        $arr = ["Оплачен","Подтверждён","Подтвержден","Оплачен по счёту","Оплачен по счету"];
        if(in_array($item["statusText"],$arr)) {
            $tickets = $item["tickets"];
            foreach($tickets as $el) {
                $mail = $el["userEmail"];
                $password = generatePassword(8);
                $hash = hash("md5",$mail.$password);
                $name = $el["userName"];
                $query = "INSERT INTO `users` (`name`,`email`,`password`,`hash`) VALUES
                        ('$name','$mail','$password','$hash')";
                $result = DB::conn()->INSERT($query);
                if($result) {
                    $text = "<html lang=\"en\">
                        <head>
                            <meta charset=\"UTF-8\">
                            <title>Title</title>
                        </head>
                        <body>
                            <table>
                                <tr>
                                    <h2>Видеозаписи конференции<br>
                                «Суровый Питерский SMM. Эпизод VI»<br>
                                26-29 октября 2020 г.</h2>
                                    <p>Видеозаписи доступны по адресу: 
                                    <a href=\"https://smmconfa.ru/episode6/\" target=\"_blank\">
                                    https://smmconfa.ru/episode6/</a></p>
                                    <p>Логин: $mail <br> Пароль: $password</p>
                                    <p></p>
                                    <p></p>
                                    <p>Также вы можете:</p>
                                    <ul>
                                        <li><a href='https://smmconfa.ru/docs2020/presentations'>Посмотреть презентации спикеров</a></li>
                                        <li><a href='https://smmconfa.ru/docs2020/certificate'>Скачать сертификат участника</a></li>
                                        <li><a href='https://tele.click/joinchat/C-qE0j931FP83oAdJrNLJw'>Вступить в чат участников в Telegram</a></li>
                                    </ul>
                                    <p></p>
                                    <p></p>
                                    <p>По вопросам можно обращаться по электронной почте: info@smmconfa.ru</p>
                                </tr>
                            </table>
                        </body>
                     </html>";
                    $m = sendM($mail,$text);
                }
				
				 
				
				$mysqli = mysqli_connect("localhost","natafrj5_smmd20","1qaz@WSX","natafrj5_smmd20");
				$mysqli->query("SET NAMES UTF8");
				$mysqli->query("SET CHARSET SET UTF8");
				
				$query = "INSERT INTO `users` (`name`,`surname`,`mail`) VALUES 
					('','$name','$mail')";
				$mysqli->query($query);
				
				$query = "INSERT INTO `users_co` (`name`,`surname`,`mail`) VALUES 
					('','$name','$mail')";
				$mysqli->query($query);
            }
        }
        else {
            $tickets = $item["tickets"];
            foreach($tickets as $el) {
                $mail = $el["userEmail"];
                $query = "DELETE FROM `users` WHERE `email` = '$mail'";
                $result = DB::conn()->DELETE($query);
            }
        }
    }
}