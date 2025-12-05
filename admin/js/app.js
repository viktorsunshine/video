/**
 * Created by admin on 06.02.2017.
 */
$(document).ready(function () {
    $('#example').DataTable({
        "bDestroy": true
    });
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "10000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };


    $("#uploadVForm").submit(function () {
        var this1 = $(this);
        var formData = new FormData(this1[0]);
        // var formData = new FormData($(this)[0]);
        //var formData = new FormData($('form[name="auploadfile"]')[0]);
        $(".loader p").html("Идет загрузка видеозаписей...");
        $(".loader_wrapper").fadeIn(200);
        $.ajax({
            type: "POST",
            url: "uploadVideos.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                console.log(res);
                $("#file").val("");
                if (res=="success") {
                    window.location.href="videos.php?msg=Видеозаписи успешно добавлены";
                }
                else {
                    $(".loader_wrapper").fadeOut(200);
                    toastr.error(res);
                }
            }
        });
        return false;
    });
    $("#uploadDForm").submit(function () {
        var this1 = $(this);
        var formData = new FormData(this1[0]);
        // var formData = new FormData($(this)[0]);
        //var formData = new FormData($('form[name="auploadfile"]')[0]);
        $(".loader p").html("Идет загрузка презентаций...");
        $(".loader_wrapper").fadeIn(200);
        $.ajax({
            type: "POST",
            url: "uploadDocs.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                console.log(res);
                $("#file").val("");
                if (res=="success") {
                    window.location.href="docs.php?msg=Презентации успешно добавлены";
                }
                else {
                    $(".loader_wrapper").fadeOut(200);
                    toastr.error(res);
                }
            }
        });
        return false;
    });
    $("#uploadForm").submit(function () {
        var this1 = $(this);
        var formData = new FormData(this1[0]);
        // var formData = new FormData($(this)[0]);
        //var formData = new FormData($('form[name="auploadfile"]')[0]);
        $(".loader p").html("Идет загрузка пользователей...");
        $(".loader_wrapper").fadeIn(200);
        $.ajax({
            type: "POST",
            url: "uploadUsers.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                console.log(res);
                $("#file").val("");
                if (res=="success") {
                    window.location.href="index.php?msg=Пользователи успешно добавлены";
                }
                else {
                    $(".loader_wrapper").fadeOut(200);
                    toastr.error(res);
                }
            }
        });
        return false;
    });

    $("body").on("click",".send_one",function(){
        var data = $(this).attr("rel");
        $.ajax({
            type: "POST",
            url: "sendOne.php",
            data: {'id':data},
            dataType: "json",
            success: function (res) {
                console.log(res);
                if (res.msg_type == "success") {
                    toastr.success(res.msg);
                }
                else {
                    toastr.error(res.msg);
                }
            }
        });
        return false;
    });

    $("#sendAll").submit(function(){
        var this1 = $(this);
        var data = $(this).serialize(); 
        $(".loader p").html("Запускается скрипт отправки...");
        $(".loader_wrapper").fadeIn(200).delay(2000).fadeOut(200);
        $.ajax({
            type: "POST",
            url: "sendAll.php",
            data: data, 
            success: function (res) { 
                if (res.msg_type == "success") {
                    // $(".loader p").delay(1000).html(res.msg);
                    // $(".loader_wrapper").delay(4000).fadeOut(200);
                    toastr.success(res.msg);
                }
                else {
                    // $(".loader p").delay(1000).html(res.msg);
                    // $(".loader_wrapper").delay(4000).fadeOut(200);
                    toastr.error(res.msg);
                }
            }
        });
        return false;
    });


    // $("#addUser").submit(function(){
    //     var this1 = $(this);
    //     var data = new FormData(this1[0]);
    //     $.ajax({
    //         type: "POST",
    //         url: "addUser.php",
    //         data: data,
    //         processData: false,
    //         contentType: false,
    //         success: function (res) {
    //             console.log(res);
    //         }
    //     });
    //     return false;
    // });


    $('.form input[type="text"]').focus(function(){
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
        else if($(this).hasClass("phone_input") && $(this).val().length!=17) {
            $(this).addClass('invalid');
            a = 0;
        }
        else if($(this).hasClass("email_input") && !validateEmail($(this).val())) {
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



// $(".deleteUser").click(function(){
//     var data = $(this).attr("rel");
//     var this1 = $(this);
//     $.ajax({
//         type: "POST",
//         url: "deleteUser.php",
//         data: {'id':data},
//         dataType: "json",
//         success: function (res) {
//             console.log(res);
//             if (res.msg_type == "success") {
//                 toastr.success(res.msg);
//                 this1.closest("tr").css("display","none");
//             }
//             else {
//                 toastr.error(res.msg);
//             }
//         }
//     });
//     return false;
// })