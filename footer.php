<?php
include $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php';?>


<footer>
    <div class="container">
        <div class="f_logo">
            <a href="https://spbprompt.ru">
                <img src="<?=get_template_directory_uri();?>/img/f_logo.svg" alt="">
            </a>
        </div>
        <div class="footer">
            <div class="copyright">
                <p>© <?php echo date('Y'); ?>. «Ивентология»</p>
            </div>
            <div class="f_links">
                <?php
                wp_nav_menu([
                    'theme_location' => 'foot_menu',
                    'container' => false
                ]);
                ?>
            </div>
            <div class="f_info">
                <p>Дизайн: <a href="https://t.me/urrsunn" target="_blank">@urrsunn</a></p>
                <p>Программирование: <a href="https://webking.pro/" target="_blank">WebKing</a></p>
            </div>
        </div>
    </div>
</footer>


<!--  
<footer>
    <div class="container">
        <div class="footer">
            <div class="footer_left">
                <p>Есть события, которые нельзя
                    пропустить. Подпишитесь, чтобы
                    быть в курсе!</p>
            </div>
            <div class="footer_right">
                <form action="">
                    <input type="email" name="email" placeholder="Напишите E-mail">
                    <button class="btn bgb">ВПЕРЕД!</button>
                </form>
            </div>
        </div>

        <div class="f_contacts">
            <div class="f_contacts_left">
                <a href="tel:<?php echo $global_phone;?>"><?php echo $global_phone;?></a>
                <a href="mailto:info@smmconfa.ru">info@smmconfa.ru</a>
                <div class="soc_footer">
                    <a target="_blank" href="https://vk.com/smmconfa">
                        <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0303 0H7.96965C1.52576 0 0 1.52576 0 7.96965V15.0303C0 21.4742 1.52576 23 7.96965 23H15.0303C21.4742 23 23 21.4742 23 15.0303V7.96965C23 1.52576 21.458 0 15.0303 0ZM18.5688 16.41H16.897C16.2639 16.41 16.0692 15.9068 14.933 14.7544C13.9428 13.7968 13.5046 13.6669 13.2611 13.6669C12.9203 13.6669 12.8229 13.7643 12.8229 14.235V15.7445C12.8229 16.1503 12.693 16.3938 11.6217 16.3938C9.8525 16.3938 7.8885 15.3225 6.50882 13.326C4.43119 10.4044 3.86309 8.21313 3.86309 7.75864C3.86309 7.51517 3.96048 7.28793 4.43119 7.28793H6.10303C6.52505 7.28793 6.68737 7.48271 6.84968 7.93719C7.67749 10.3232 9.05716 12.4171 9.62526 12.4171C9.83627 12.4171 9.93366 12.3197 9.93366 11.7841V9.31687C9.86874 8.18066 9.26817 8.08327 9.26817 7.67749C9.26817 7.48271 9.43049 7.28793 9.69019 7.28793H12.3197C12.6768 7.28793 12.8066 7.48271 12.8066 7.90473V11.2322C12.8066 11.5893 12.9689 11.7191 13.0663 11.7191C13.2773 11.7191 13.4559 11.5893 13.8454 11.1997C15.0466 9.8525 15.9068 7.77488 15.9068 7.77488C16.0205 7.5314 16.2152 7.30416 16.6373 7.30416H18.3091C18.8123 7.30416 18.9259 7.56387 18.8123 7.92096C18.6013 8.89485 16.5561 11.7841 16.5561 11.7841C16.3776 12.0762 16.3126 12.2061 16.5561 12.5307C16.7346 12.7742 17.319 13.2773 17.7085 13.7318C18.4227 14.5434 18.9746 15.2251 19.1207 15.6958C19.283 16.1665 19.0395 16.41 18.5688 16.41Z" fill="#FF3838"></path>
                        </svg>
                    </a> 
                </div>
            </div>
            <div class="partners_info">
                <p>
                    Партнерство: Светлана Ерохова<br>
                    <a href="tel:+79045171253">+7 (904) 517-12-53</a><br>
                    <a href="mailto:s.erokhova@gmail.com">s.erokhova@gmail.com</a>
                </p>
            </div>
        </div>
    </div>
 

    <div class="copyright_block">
        <div class="container">
            <div class="copyright">
                <div class="copyright_left">
                    <p>&copy;<?php echo date('Y');?>. «Точка доступа»<br>
                        Айдентика и дизайн —
                        <a target="_blank" href="http://grandizz.ru/">GrandizzDesign</a><br>
                        Веб-разработка — <a target="_blank" href="https://webking.pro/">WebKing</a>
                    </p>
                </div>

                <ul class="copyright_right">
    <li><a href="/privacy" target="_blank" class="">Политика конфиденциальности</a></li>
    <li><a href="/personal" target="_blank" class="">Согласие на обработку персональных данных</a></li>
    <li><a href="/oferta" target="_blank" class="">Оферта</a></li>
    <li><a href="/credit" target="_blank" class="">Условия рассрочки</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer> -->