<?php
require "./admin/core/core.php";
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
    <main class="videos_page">
        <div class="container">
            <div class="main">
                <ul class="breadcrumb">
                    <li><a href="./">Личный кабинет</a></li>
                    <li class="active">Видеозаписи</li>
                </ul>

<!--                 <div class="pr_block_title_type">
                  <p>
                    <span>Вид: <b>Список</b></span>
                    <strong>Таблица</strong>
                  </p>
                </div> -->

                <h2 class="title">Видеозаписи</h2>
				
				<?php if($r_email != "free@spbprompt.ru"){ ?>
					
				<div class="pr_block">
                    <div class="pr_left">
                        <div class="pr_nav">
                            <ul>

<li data-stream="0"  <?php if ( !$stream ):?>class="active"<?php endif;?>>Все потоки</li>

<li data-stream="1"  <?php if ( $stream && $stream == 1 ):?>class="active"<?php endif;?>>Нейросети для ниш</li>
<li data-stream="2"  <?php if ( $stream && $stream == 2 ):?>class="active"<?php endif;?>>Нейросети для бизнеса</li>
<li data-stream="3"  <?php if ( $stream && $stream == 3 ):?>class="active"<?php endif;?>>Нейросети для маркетинга</li>

                            </ul>
                        </div>
                    </div>

                    <div class="pr_right">

                        <div class="pr_body">
                            <div class="pr_body_box">

                                <div class="no_video">Нет видео по такому запросу</div>

                                <?php if($r_email == "free@spbprompt.ru"): ?>

                                  <?php 
                                  $query = "SELECT * FROM `videos` WHERE `id` = '95' OR `id`='96'";
                                  $result = DB::conn()->SELECT($query);
                                  foreach($result as $vid):?>
                                  <div class="pr_item stream_0">
                                      <div class="pr_speaker">
                                          <p><a href="video?id=<?=$vid["id"]?>&stream=<?=$vid["stream"]?>" target="_blank"><?=$vid["name"]?></a></p>
                                          <p><?=$vid["description"]?></p>
                                      </div>
                                  </div>
                                  
                                  <?php endforeach;?>

                                <?php else:?>

                                  <?php 
                                  $query = "SELECT * FROM `videos`";
                                  $result = DB::conn()->SELECT($query);
                                  foreach($result as $vid):?>

<?php if ( $vid["stream"] == 1 ):?><?php $cat = 'Нейросети для ниш';?><?php endif;?>
<?php if ( $vid["stream"] == 2 ):?><?php $cat = 'Нейросети для бизнеса';?><?php endif;?>
<?php if ( $vid["stream"] == 3 ):?><?php $cat = 'Нейросети для маркетинга';?><?php endif;?>
 

                                  <div class="pr_item day_<?=$vid["date"]?> stream_0 stream_<?=$vid["stream"]?>">
                                      <div class="pr_item_h">
                                          <p class=""><?php echo $cat;?></p>
                                      </div>
                                      <div class="pr_speaker">
                                          <p><a href="video?id=<?=$vid["id"]?>&stream=<?=$vid["stream"]?>" target="_blank"><?=$vid["name"]?></a></p>
                                          <p><?=$vid["description"]?></p>
                                      </div>
                                  </div>
                                  
                                  <?php endforeach;?>

                                <?php endif;?>

                            </div>
 
                        </div>

                    </div>
                </div>


                <div class="program_tables" style="display: none;">
					
                  <table class="program_table day1" cellspacing="0" cellpadding="0">
                      <thead>
                      <tr>
                          <th>7 ДЕКАБРЯ <span>СУББОТА</span></th>

<th>Нейросети для ниш</th>
<th>Нейросети для бизнеса</th>
<th>Нейросети для маркетинга</th>
                        
                      </tr>
                      </thead>
                      <tbody>
                      <?php
                      $day_query = "SELECT * FROM `videos` WHERE `date`='1' ORDER BY `time` ASC";
                      $results = DB::conn()->SELECT($day_query);
                      $total_count = count($results);
                      $time_count = 0;
                      if ($results) { 
                        foreach ($results as $key=>$value ){ 
  
                          if ( $value['time'] > $time_count ) {
                            if ( $time_count > 0 ) {
                              echo '</tr>';
                            }
                            echo '<tr><td class="program_td_time">';
                            if ( $value['time'] == 1 ) { echo '11:00<br>12:00'; }
                            if ( $value['time'] == 2 ) { echo '12:30<br>13:30'; }
                            if ( $value['time'] == 3 ) { echo '14:00<br>15:00'; }
                            if ( $value['time'] == 4 ) { echo '16:00<br>17:00'; }
                            if ( $value['time'] == 5 ) { echo '17:30<br>18:30'; }
                            if ( $value['time'] == 6 ) { echo '19:00<br>21:00'; }
                          echo '</td>';
                          }
  
                          echo '<td><h6><a href="/video2024/video?id='.$value['id'].'&stream='.$value['stream'].'?>" target="_blank">'.$value['name'].'</a></h6><p>'.$value['description'].'</td>';
  
                          if ( $value['time'] == $total_count ) {
                            echo '</tr>';
                          }
  
                          $time_count = $value['time'];
                        }
                      }?>
                      </tbody>
                  </table>
  
                  <table class="program_table day2" cellspacing="0" cellpadding="0">
                      <thead>
                      <tr>
                      </tr>
                      </thead>
                      <tbody>
                      <?php
                      $day_query2 = "SELECT * FROM `videos` WHERE `date`='2' ORDER BY `time` ASC";
                      $results2 = DB::conn()->SELECT($day_query2);
                      $total_count = count($results2); 
                      $count = 0;
                      $time_count = 0;
                      if ($results2) { 
                        foreach ($results2 as $key=>$value ){ 
                        $count++; 
  
                          if ( $value['time'] > $time_count ) {
                            if ( $time_count > 0 ) {
                              echo '</tr>';
                            }

                            echo '<td class="program_td_time">';
                            if ( $value['time'] == 1 ) { echo '11:00<br>12:00'; }
                            if ( $value['time'] == 2 ) { echo '12:30<br>13:30'; }
                            if ( $value['time'] == 3 ) { echo '14:00<br>15:00'; }
                            if ( $value['time'] == 4 ) { echo '16:00<br>17:00'; }
                            if ( $value['time'] == 5 ) { echo '17:30<br>18:30'; }
                            if ( $value['time'] == 6 ) { echo '19:00<br>21:00'; }
                          echo '</td>';
                          }
                            
                          if ( $value['stream'] == 9 ) {
                            echo '<td class="last">';
                          } elseif ( $value['stream'] == 3 ) {
                            echo '<td class="col4">';
                          } else {
                            echo '<td>';
                          }
  
                          echo '<h6><a href="/video2024/video?id='.$value['id'].'&stream='.$value['stream'].'?>" target="_blank">'.$value['name'].'</a></h6><p>'.$value['description'].'</p></td>';
  
                          if ( $value['time'] == $total_count ) {
                            echo '</tr>';
                          }
  
                          $time_count = $value['time'];
                        }
                      }?>
                      </tbody>
                  </table>

                </div>


                <?php } else { 
						$query = "SELECT * FROM `videos` WHERE `id` = '5' OR `id`='17'";
						$result = DB::conn()->SELECT($query);
						foreach($result as $vid){
						?>
						<div class="pr_item">
							<div class="pr_speaker">
								<p><a href="/video2024/video?id=<?=$vid["id"]?>&stream=<?=$vid["stream"]?>"><?=$vid["name"]?></a></p>
								<p><?=$vid["description"]?></p>
							</div>
						</div>
						
						<?php
						}
				}?>


<!--                 <div class="m_partner_box">
                    <div class="m_partner">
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
function show_vids() {
  var stream = $('.pr_nav li.active').data('stream'),
      day = '1';
  $('.pr_item, .no_video').css('display','none');

  $('.pr_day1').css('opacity','1');

  if ( $('.pr_item.day_'+day+'.stream_'+stream).length ) {
    $('.pr_item.day_'+day+'.stream_'+stream).css('display','block');
  } else {
    $('.pr_day').addClass('active');
    $('.pr_day'+day).removeClass('active');
    var day = $('.pr_day.active').data('day');
    $('.pr_item.day_'+day+'.stream_'+stream).css('display','block');
  };

};

show_vids();

$('.pr_nav li').click(function(){
  $('.pr_nav li').removeClass('active');
  $(this).addClass('active');
  show_vids();
});

</script>


<style>
.program_table tbody tr td h6 {display: inline;}
.program_table tbody tr td a {text-decoration: underline red;}
.program_table tbody tr td a:hover {text-decoration: none;}

.main {position: relative;}

.pr_block_title_type {position: absolute; right: 0; top: 30px;}
.pr_block_title_type span:hover,
.pr_block_title_type b:hover {cursor: default;}
.pr_block_title_type strong:hover {cursor: pointer;}

.program_table tbody tr td:nth-child(2):before {content:"ВКОНТАКТЕ";}
.program_table tbody tr td:nth-child(3):before {content:"КОМПЛЕКСНЫЙ SMM-1";}
.program_table tbody tr td:nth-child(4):before {content:"ТРЕНДЫ";}
.program_table tbody tr td:nth-child(5):before {content:"ПОДКАСТЫ";}
.program_table tbody tr td:nth-child(6):before {content:"МЕССЕНДЖЕРЫ";}
.program_table tbody tr td:nth-child(7):before {content:"КОМПЛЕКСНЫЙ SMM-2";}
.program_table tbody tr td:nth-child(8):before {content:"SMM КАК БИЗНЕС";}
.program_table tbody tr td:nth-child(9):before {content:"ПАРТНЕРСКИЙ ";}

.program_table.day1 tbody tr td:nth-child(9):before,
.program_table.day2 tbody tr td:nth-child(8):before {display: none;}
</style>

<script>

$('.program_table.day2 tr').each(function () { 
  if ( $(this).find('td.last').length ) {
    $(this).find('td.last').insertAfter($(this).find('td.col4'));
  } else {
    $(this).find('td:last').clone().css('font-size','0').text('-').insertAfter($(this).find('td.col4'));
  }
});


$('.pr_block_title_type strong').click(function () { 
  var parent = $(this).closest('.pr_block_title_type');
  var b_text = parent.find('b').text();
  var strong_text = parent.find('strong').text();
  parent.find('strong').text(b_text);
  parent.find('b').text(strong_text);
  if ( strong_text == 'Таблица' ) {
    $('.pr_block').css('display','none');
    $('.program_tables').fadeIn(200);
    $('body').addClass('videos_table');
  } else {
    $('.program_tables').css('display','none');
    $('.pr_block').fadeIn(200);
    $('body').removeClass('videos_table');
  };
});
</script>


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