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
	if ($r_email == "spbprompt.ru") {
		$id = stripcslashes($_GET["id"]);
		if($id == '5' || $id == '17'){
			
		}
		else {
			header("Location: ./");
		}
    }
    elseif ($r_email != "spbprompt.ru") {
        if ($log == $result[0]["log"]) {
            $date=date("Y-m-d H:i:s");
            $query_date = "UPDATE `users` SET `date`='$date' WHERE `hash` = '$hash'";
            $result_date = DB::conn()->UPDATE($query_date);
        }
        else {
            header("Location: login");
        }
    }
    else {
        header("Location: login");
    }    
}

else {
    header("Location: ./login");
}
/*if ($result) {
    if ($log == $result[0]["log"]) {
        $date=date("Y-m-d H:i:s");
        $query_date = "UPDATE `users` SET `date`='$date' WHERE `hash` = '$hash' AND `log`='$log'";
        $result_date = DB::conn()->UPDATE($query_date);
    }
    else {
        header("Location: ./login");
    }
}
*/

$stream = stripcslashes($_GET["stream"]);?>

<!DOCTYPE html>
<html lang="ru">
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
    <main class="">
        <div class="container">
            <div class="main">
                <div class="video_page">

<div class="back-to-index">
  <a href="videos<?php if($stream):?>?stream=<?php echo $stream;?><?php endif;?>">Назад</a>
</div>

                    <?php
                    $id = stripcslashes($_GET["id"]);
                    $query = "SELECT * FROM `videos` WHERE `id`='$id' LIMIT 1";

                    $result = DB::conn()->SELECT($query);
                    if($result) {
                        ?>
                        <h2><?=$result[0]["name"];?></h2>
                        <p><?=$result[0]["description"];?></p>



                        <div class="video_frame">
                            <div style="position: relative; padding-top: 55.22%; width: 100%">
    <iframe src="https://kinescope.io/<?=$result[0]["video_link"];?>" allow="autoplay; fullscreen; picture-in-picture; encrypted-media;" 
    frameborder="0" allowfullscreen style="position: absolute; width: 100%; height: 100%; top: 0; left: 0;"></iframe></div>
                        </div>

                    <?php 
                    $prev_id = $id - 1;
                    $next_id = $id + 1;?>

                        <div class="video_nav">

                            <?php if ( $prev_id != 601 ):?>
                                <a href="video?id=<?php echo $prev_id;?>" class="video_nav__item video_nav__prev">
                                    <div class="video_nav__arrow"></div>
                                    <span>Предыдущее<br> видео</span>
                                </a>
                            <?php endif;?>

                            <?php if ( $next_id != 623 ):?>
                                <a href="video?id=<?php echo $next_id;?>" class="video_nav__item video_nav__next">
                                    <div class="video_nav__arrow"></div>
                                    <span>Следующее<br> видео</span>
                                </a>
                            <?php endif;?>

                            <a target="_blank" href="<?=$result[0]["pres_link"];?>" class="video_pres_download"><div class="download"></div> Скачать<br> презентацию</a>
                        </div>


                        <?php
                    }
                    else {
                        ?>
                        <h2>Видеозапись не найдена!</h2>
                        <?php
                    }

                    ?>

                </div>

                
                <div class="video_attention">*Instagram, Facebook, WhatsApp, Viber, Twitter - запрещенные на территории Российской Федерации организации</div>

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