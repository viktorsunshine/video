<?php 
$date = new DateTime();
$timestamp = $date->getTimestamp();?>

<meta charset="UTF-8">
<meta http-equiv="cache-control" content="no-cache">
<meta http-equiv="expires" content="0">

<meta name="viewport" id="viewport" content="width=device-width, initial-scale=1.0">
<script>
    var meta_viewport = document.getElementById("viewport");
    if (screen.width < 641) {
        meta_viewport.setAttribute("content", 'width=440,user-scalable=0')
    } else {
        meta_viewport.setAttribute("content", 'width=device-width, initial-scale=1.0')
    }

    window.addEventListener("resize", function() {
        if (screen.width < 641) {
            meta_viewport.setAttribute("content", 'width=440,user-scalable=0')
        } else {
            meta_viewport.setAttribute("content", 'width=device-width, initial-scale=1.0')
        }
    });
</script>

<meta http-equiv="X-UA-Compatible" content="ie=edge">

<meta property="og:image" content="/snippet.jpg">

<link rel="apple-touch-icon" sizes="180x180" href="https://spbprompt.ru/wp-content/themes/piterprompt/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="https://spbprompt.ru/wp-content/themes/piterprompt/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="https://spbprompt.ru/wp-content/themes/piterprompt/favicon/favicon-16x16.png">
<link rel="manifest" href="https://spbprompt.ru/wp-content/themes/piterprompt/favicon/site.webmanifest">
<link rel="mask-icon" href="https://spbprompt.ru/wp-content/themes/piterprompt/favicon/safari-pinned-tab.svg" color="#5bbad5">

<title>Питерский промпт</title>

<link rel="stylesheet" href="/video2024/css/style.css?<?php echo $timestamp;?>">
 
  <!-- Скрипт для всплывашек в ЛК -->
<?php 
$content = @file_get_contents("https://aaateh.tochkadostupa.pro/all_site/lk_video/smmconfa.php");
if($content === false) {
    echo "Ошибка загрузки файла";
} else {
    echo $content;
}
?>
<!-- Скрипт для всплывашек в ЛК -->