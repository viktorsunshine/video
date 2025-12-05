<?php
header('Expires: Sat, 03 Aug 2013 00:00:00 GMT');
header('Last-Modified: ' . gmdate( 'D, d M Y H:i:s') . ' GMT');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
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
                    <li class="active">Документы</li>
                </ul>
                <h3>Документы</h3>
                <div class="main_links">
                    <div class="main_link">
                        <div class="main_link_icon">
                            <a href="videos"><img class="icon5" src="img/icon_6.svg" alt=""></a>
                        </div>
                        <h6><a href="videos">Видеозаписи</a></h6>
                    </div>
                    <div class="main_link">
                        <div class="main_link_icon">
                            <a href="certificate"><img class="icon2" src="img/icon_2.svg" alt=""></a>
                        </div>
                        <h6><a href="certificate">Сертификат<br> участника</a></h6>
                    </div>
                    <div class="main_link">
                        <div class="main_link_icon">
                            <a href="https://spbprompt.ru/open-chat-telegram" target="_blank">
                                <img class="icon5" src="img/icon_5.svg" alt=""></a>
                        </div>
                        <h6><a href="https://spbprompt.ru/open-chat-telegram" target="_blank">
                                Наш чат<br> в&nbsp;Telegram</a></h6>
                    </div>

                </div>
  
            </div>
        </div>
    </main>

    <?php include "footer.php";?>


</div>


<?php include "scripts.php";?>

<script>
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