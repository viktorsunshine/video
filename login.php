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
if ($result) {
    if ($log == $result[0]["log"]) {
        $date=date("Y-m-d H:i:s");
        $query_date = "UPDATE `users` SET `date`='$date' WHERE `hash` = '$hash' AND `log`='$log'";
        $result_date = DB::conn()->UPDATE($query_date);
        if ($result_date) {
            header("Location: ./");
        }
    }
    else {
    }
}
else {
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


</head>
<body>
<div class="page_wrapper">


<header class="scroll v2_header">
    <div class="container">
        <div class="header_mob">
            <div class="logo">
                <a href="https://spbprompt.ru">
                    <img height="46" src="https://spbprompt.ru/wp-content/uploads/2024/09/frame-23.svg" class="attachment-full size-full" alt="" decoding="async">                </a>
            </div>
            <div class="mobile_toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        <div class="header">
            <div class="logo">
                <a href="https://spbprompt.ru">
                    <img height="46" src="https://spbprompt.ru/wp-content/uploads/2024/09/frame-23.svg" class="attachment-full size-full" alt="" decoding="async">                </a>
            </div>
            <nav>

<ul id="menu-glavnoe-menyu" class="menu">
<li id="menu-item-974" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-974"><a target="_blank" rel="noopener" href="https://spbprompt.ru/program/">Программа</a></li>
<li id="menu-item-144" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-144"><a href="/#about" aria-current="page">О форуме</a></li>
<li id="menu-item-144" class="menu-item menu-item-type-custom menu-item-object-custom current-menu-item current_page_item menu-item-144"><a href="/video2024/faq" aria-current="page">FAQ</a></li>

</ul>            

</nav>


            <div class="h_right">
                                <a href="tel:89014177605">8 901 417 76 05</a>
                <a href="mailto:info@spbprompt.ru">info@spbprompt.ru</a>
            </div>
                            <div class="h_soc">
                                            <a href="https://vk.com/promptconf" target="_blank"><img src="img/vk_icon.svg" alt=""></a>
                                            <a href="http://spbprompt.ru/kanal-telegram" target="_blank"><img src="img/tg_icon.svg" alt=""></a>
                                    </div>
                        </div>
    </div>
</header>

 


    <main class="login_wrapper">
        <div class="container">
            <div class="main">

                <div class="login_page">
                    <div class="head_box">
                        <div class="head_icon">
                            <img src="/wp-content/uploads/2024/09/frame-23.svg" alt="">
                        </div>
                        <div class="head_text">
                            <h5>6—7 декабря 2024. Санкт-Петербург</h5>
                            <h1>Питерский промпт</h1>
                        </div>
                    </div>
                    <div class="auth_box">
                        <h3>Введите электронный адрес, который
                            вы указывали при регистрации</h3>
                        <form action="" class="login" id="login">
                            <p id="error">
                                Если у вас не получилось войти проверьте:<br>
                                - Что вы ввели верные логин и пароль<br>
                                - Вышли со всех прочих устройств и браузеров (доступ только с одного устройства)<br>
                                - Подождите 2-3 минуты, перезапустите браузер и попробуйте войти снова.<br>
                                - Если вы видите это сообщение, но ещё не заходили, попробуйте зайти через режим инкогнито или другой браузер.<br>
<!--                                Если не получилось войти, напишите на почту Дмитрию Фердману:-->
<!--                                <a href="https://vk.com/dima_ferdman">https://vk.com/dima_ferdman</a>-->
                            </p>
                            <input type="email" placeholder="E-mail" name="login">
                            <input type="password" placeholder="Пароль" name="password">
                            <button class="btn bgb v1">Войти</button>
                            <div class="i_forgot">Я забыл пароль или не получил письмо с доступом</div>
                        </form>

                        <div class="pass_ret_form">
                            <div class="pass_ret_title">Введите e-mail, указанный при регистрации</div>
                            <form id="iforgot_form" data-scpath="/video2024/admin/sendOne_forgot.php" novalidate>
                              <input type="email" placeholder="E-mail" name="iforgot_mail">
                              <button class="btn bgb">Отправить доступы</button>
                            </form>
                          <div class="pass_ret_success">Спасибо. Доступы придут вам на указанный e-mail в течение 10&nbsp;минут</div>
                          <div class="pass_ret_empty">Пожалуйста, введите корректный e-mail</div>
                          <div class="pass_ret_error">Введенный e-mail отсутствует в базе. Убедитесь, что ввели его без ошибок</div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include "footer.php";?>


</div>


<?php include "scripts.php";?>

<script>
  $("#login").submit(function(){
      var this1 = $(this);
      var data = new FormData(this1[0]);


      $.ajax({
          type: "POST",
          url: "admin/login.php",
          data: data,
          dataType: "json",
          processData: false,
          contentType: false,
          success: function (res) {
              console.log(res);
              if (res.type == "success") {
                  window.location = "./";
              }
              else if (res.type = "error") {
                  //$("#error").html(res.msg);
                  $("#error").slideDown(300);
              }

          }
      });
      return false;
  });
</script>

</body>
</html>