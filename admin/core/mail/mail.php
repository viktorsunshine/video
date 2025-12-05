<?php
header("Content-Type: text/html; charset=utf-8");
require "PHPMailerAutoload.php";

//Объявляешь переменные и забираешь данные с формы
//все внизу проверка на корректность введенного емейла пользуном можешь ее не использовать

if (filter_var("мыло пользователя без ковычек", FILTER_VALIDATE_EMAIL)) {
    $mail = new PHPMailer();
    $mail->CharSet = 'UTF-8';
    $mail->Subject="Тема письма";
    $mail->addAddress("Кому");
    $mail->setFrom('Почта отправителя',"От кого расшифровка");
    $mail->msgHTML('
        <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title>Document</title>
            </head>
            <body>
                <table>
                    <tbody>
                        <tr>
                            <p></p>
                        </tr>
                    </tbody>
                </table>
            </body>
         </html>');
    $m = $mail->send();
}