<?php
require "admin/core/core.php";
$hash = $_COOKIE["hash"];
$log = $_COOKIE["log"];
//echo $hash;
//echo $hash;
$query = "SELECT * FROM `users` WHERE `hash` = '$hash' AND `log`='$log' LIMIT 1";
$result = DB::conn()->SELECT($query);
$r_email = $result[0]['email'];
if ($result) {
	if ($r_email == "free@spbprompt.ru") {
    }
    elseif ($r_email != "free@spbprompt.ru") {
        if ($log == $result[0]["log"]) {
            $date=date("Y-m-d H:i:s");
            $query_date = "UPDATE `users` SET `date`='$date' WHERE `hash` = '$hash'";
            $result_date = DB::conn()->UPDATE($query_date);
        }
        else {
            header("Location: ./login");
        }
    }
    else {
        header("Location: ./login");
    }
}
else {
    header("Location: ./login");
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <?php require "head.php";?>


    <link rel="stylesheet" href="css/style.css">

</head>
<body>
<div class="page_wrapper">
    <?php include "header.php";?>
    <main class="videos_page">
        <div class="container">
            <div class="main">
                <ul class="breadcrumb">
                    <li><a href="./">Личный кабинет</a></li>
                    <li class="active">Сертификат</li>
                </ul>

                <h3>Сертификат участника</h3>
                <div class="sertif">
                    <p>
Уважаемый участник! На этой странице вы можете скачать чистый бланк сертификата,
самостоятельно распечатать
его и повесить на самое видное место в вашем офисе.</p>
<p>Либо воспользоваться нашим удобным сервисом по генерации именного сертификата.
Для этого просто введите ваши Имя и Фамилию в нужное поле, а далее Илон Маск всё сделает за вас!

Приятного сертифицирования!</p>

                    <div class="sertif_box">
                        <div class="sertif_left"> 
                            <div class="sertif_corp">
                                <img src="/online/cert2024.jpg" alt="">
                                <a href="./admin/certificate.pdf" target="_blank"></a>
                            </div>
                        </div>
                        <div class="serttif_right">
                            <p>Скачать сертификат</p>
                            <form class="sert_form">
                                <!--                                <input type="email" required value=""-->
                                <!--                                       name="name12"-->
                                <!--                                       placeholder="Введите ваш E-mail">-->

                                <input type="text" value="<?=$result[0]["name"];?>" name="name2">
                                <input type="hidden" value="<?=$result[0]["email"];?>" name="name">
                                <p id="error">Ошибка! Введите корректный E-mail</p>
                                <input type="submit" value="Получить сертификат">
                            </form>
                        </div>
                    </div>
                </div>

<!--                 <div class="m_partner_box">
                    <div class="m_partner">
                        <div class="m_partner_slide">
                            <a target="_blank"
                               href="https://clc.am/form-skillbox">
                                <img src="img/skillbox_banner.png" alt="">
                            </a>
                        </div>
                        <div class="m_partner_slide">
                            <a target="_blank"
                               href="https://nethouse.ru/?p=smmconfa">
                                <img src="img/net_banner.png" alt="">
                            </a>
                        </div>
                    </div>
                </div> -->
                

            </div>
        </div>
    </main>

    <?php include "footer.php";?>


</div>


<?php include "scripts.php";?>

<script>


    //admin/pdf.php
    $(".sert_form").submit(function (e) {
        var scroll = $(window).scrollTop();
        //e.preventDefault();
        $("#error").fadeOut(0);
        var this1 = $(this);
        var form_data = $(this).serialize(); //собераем все данные из формы
        if (this1) {
            $.ajax({
                type: "POST", //Метод отправки
                url: "admin/pdf1.php", //путь до php фаила отправителя
                data: form_data,
                dataType: "json",
                success: function (res) {
                    console.log(res);
                    if(res.type == "success") {
                        // window.location.href = "update#ok"
                        //alert("Ваши данные обновлены");
                        //$("#error").fadeIn(200).text("Ваши данные успешно обновлены");
                        //$("#error").fadeIn(200).html(`<a target="_blank" href="admin/${res.url}">Скачать сертификат</a>`);
                        // $(".black_layout").fadeIn(200, function () {
                        //     $("#download_popup").css("top", scroll).fadeIn(300);
                        //     // $("#download_popup").fadeIn(200);
                        //     $(".download_btn").attr("href","/docs2021/admin/"+res.url);
                        // });

                        window.open("admin/"+res.url, '_blank').focus();

                    }
                    else {

                        $(".black_layout").fadeIn(200, function () {
                            $("#error_popup").css("top", scroll).fadeIn(300);
                            // $("#error_popup").fadeIn(200);
                        });
                        //alert(res);
                        //$("#error").fadeIn(200).html(`${res.msg}`);

                    }
                }
            });
        }
        else {
            $("#error").fadeIn(200);
            //alert("Все поля обязательны к заполенению")
        }
        return false;
    });

    //alert(document.cookie);
    function getCookie(name) {
        var value = "; " + document.cookie;
        var parts = value.split("; " + name + "=");
        if (parts.length == 2) return parts.pop().split(";").shift();
    }

    //alert(login);
    function userPing(){
        var hash = getCookie("hash");
        var log = getCookie("log");
        $.ajax({
            type: "POST",
            url: "admin/ping.php",
            data: {'data': hash,'log':log},
            dataType: "json",
            statusCode: {
                404 : function(){
                    window.location ="/";
                }
            },
            success: function (res) {
                console.log(res);
                if (res.msg_type != "success") {
                    window.location ="./login";
                }
            }
        });
    }
    userPing();
    setInterval(function(){
        userPing();
    },60000)

</script>
</body>
</html>