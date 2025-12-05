"use strict";
$(document).ready(function(){
    $(".m_partner").slick({
        dots: false,
        infinite: true,
        arrows: false,
        slidesToShow: 1,
        fade: true,
        autoplay: true,
        autoplaySpeed: 4000,
        pauseOnHover: false,
        pauseOnFocus: false

    });


    
    $(".mobile_toggle").click(function (){
        $(".mobile_toggle").toggleClass("active");
        $("header,.page_wrapper").toggleClass("active");
    });

    $("nav ul li:not(.dropdown_menu) a ,.btn").click(function (){
        $(".mobile_toggle").removeClass('active');
        $("header,.page_wrapper").removeClass("active");
    });
    $(document).click(function (e){
        if(!$(e.target).closest("header").length) {
            $("header,.page_wrapper").removeClass("active");
            $(".mobile_toggle").removeClass("active");
        }
    });

    
function validateEmail(email) {
  const re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(email);
}

$('.i_forgot').click(function(){
  $(this).css('display','none');
  $('.pass_ret_form').fadeIn(200);
});

$("#iforgot_form").submit(function(){
  var scpath = $(this).attr('data-scpath');
  var email = $('input[name="iforgot_mail"]').val();
  var is_mail_valid = validateEmail(email);

  if ( email != '' && is_mail_valid == true ) {
 
    $.ajax({
        type: "POST",
        url: scpath,
        data: {'email':email},
        success: function (res) { 
          if ( res == 'wrong_email' ) {
            $('.pass_ret_error').fadeIn(200);
          } else {
            $(this).css('display','none');
            $('.pass_ret_title').css('display','none');
            $('.pass_ret_success').fadeIn(200);
          };
        }
    });

  } else {
    
    $('.pass_ret_empty').fadeIn(200);

  };

  return false;  
});

$("#iforgot_form input").bind('input propertychange', function() {
  $('.pass_ret_error, .pass_ret_empty').css('display','none');
});



    $(".to_top").click(function(){
        $("html,body").animate({scrollTop: 0}, 300)
    });


    var input_phone = $('input[type=tel]');
    if(input_phone.length) {
        input_phone.mask('+7 (000) 000-00-00');

        input_phone.on('focus', function () {
            if ($(this).val().length == 0) {
                $(this).val('+7 (');
            }
        });
    }

    $(".close_page_popup").click(function(){
        $(this).closest(".page_popup").fadeOut(300);
    });

    $(".close_popup,.btn_back").click(function () {
        close_popup();
    });


    $(".popup_wrapper,.black_layout").click(function (e) {
        if (!$(e.target).closest(".popup").length) close_popup();
    });

    function close_popup() {
        $(".page_wrapper").removeClass("blur");
        $(".popup_wrapper").fadeOut(200, function () {
            //$("body").removeAttr("style");
            $(".black_layout").fadeOut(200);
        });
    }

    function open_popup(a) {
        scroll = $(window).scrollTop();
        // $("body").css("cssText", "overflow: hidden; position: relative; height: 100%; " +
        //     "padding-right:" + getScrollbarWidth() + "px");

        if(a == "#search_popup") {
            $(".page_wrapper").addClass("blur");
        }

        $(".black_layout").fadeIn(200, function () {
            $(a).css("top", scroll + "px").fadeIn(300);
            $(a).fadeIn(200);
        });
    }

    $(".open_popup").click(function (e) {
        e.preventDefault();
        var obj = $(this).data("popup") || $(this).attr("href");
        console.log($(obj));
        if($(obj).length) {
            open_popup(obj);
        }
        else {
            alert("System error!");
        }
    });


    $(document).on("click",".nav_icon",function(){

        $(".nav_icon").toggleClass("active");
        $(".header").toggleClass("active");
        if($(".nav_icon").hasClass("active")) {
            $("html").css("overflow-y","hidden");
        }
        else {
            $("html").removeAttr("style");
        }

    });

    $(".contact_form").submit(function() {
        var this1= $(this);
        var form_data = new FormData(this1[0]); //собераем все данные из формы
        if (is_empty(this1)){
            $.ajax({
                type: "POST", //Метод отправки
                url: "php/mail.php", //путь до php фаила отправителя
                data: form_data,
                processData: false,
                contentType: false,
                success: function (res) {
                    console.log(res);
                    // alert('Ваше сообщение успешно отправлено');
                    //код в этом блоке выполняется при успешной отправке сообщения
                    this1.trigger('reset');
                }
            });
        }
        else {
            //alert("Все поля обязательны к заполенению")
        }
        return false;
    });
    $('input.req.invalid').focus(function(){
        if($(this).hasClass('invalid')){
            $(this).removeClass('invalid');
        }
    });

});

function is_empty(elem){
    var a;
    elem.find('.req').each(function(){
        if($(this).val().length==0 || !$(this).val().replace(/\s+/g, '')) {
            $(this).addClass('invalid');
            a = 0;
        }
        else if($(this).hasClass("phone") && $(this).val().length!=17) {
            $(this).addClass('invalid');
            a = 0;
        }
        else if($(this).hasClass("mail") && !validateEmail($(this).val())) {
            $(this).addClass('invalid');
            a = 0;
        }
        else $(this).removeClass('invalid');
    });
    if (a!=0) a = 1;
    return a;
}

function validateEmail($email) {
    var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
    return emailReg.test( $email );
}


function getScrollbarWidth() {
    var outer = document.createElement("div");
    outer.style.visibility = "hidden";
    outer.style.width = "100px";
    outer.style.msOverflowStyle = "scrollbar";
    document.body.appendChild(outer);
    var widthNoScroll = outer.offsetWidth;
    outer.style.overflow = "scroll";
    var inner = document.createElement("div");
    inner.style.width = "100%";
    outer.appendChild(inner);
    var widthWithScroll = inner.offsetWidth;
    outer.parentNode.removeChild(outer);
    return widthNoScroll - widthWithScroll;
}