<?php 
$date = new DateTime();
$timestamp = $date->getTimestamp();?>

<script src="/video2024/js/jquery-3.4.1.min.js?v=1.01"></script>
<script src="/video2024/js/slick.min.js?v=1.01"></script>
<script src="/video2024/js/app.js?<?php echo $timestamp;?>"></script>

<script>
    $(".faq_btn").click(function() {
        $(".faq_body").slideToggle(400);
    });
</script>

<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(31572023, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true,
        ecommerce:"dataLayer"
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/31572023" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->