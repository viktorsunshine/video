$(document).ready(function () {
    var program_json, filter;
    var day1_arr = [], day2_arr = [], day3_arr = [];
    var n_d1_arr = [], n_d2_arr = [], n_d3_arr = [];
    var time = [
    "11:00 — 12:00",
    "12:30 — 13:30", 
    "14:00 — 15:00",
    "16:00 — 17:00", 
    "17:30 - 18:30", 
    "19:00 — 21:00"
    ];

    var type=[
        "Маркетинг в Яндексе",
        "Сервисы маркетинга",
        "Маркетинг в подкастах",
        "Influence-маркетинг",
        "Маркетинг MIX",
        "Маркетинг в мессенджерах",
        "Маркетинг ВКонтакте",
        "Комплексный маркетинг",
        "Маркетинг как бизнес",
        "Маркетинг в маркетплейсах и Авито",
        "Маркетинг крупных брендов",
        "SEO",
        "Контент-маркетинг",
        "Конверсия и лояльность",
        "Видеомаркетинг",
        "Аналитика в маркетинге",
        "Маркетинг в Нельзяграм",
        "Тренды в маркетинге",
        "Маркетинг в В2В"
    ];

    $.ajax({
        method: "POST",
        url: "admin/pr_json.php",
        dataType: "json",
        success: function (res) {
            program_json = res;
            console.log(program_json);
            program_json.forEach(function (item) {
                if (item.date == 1) {
                    day1_arr.push(item);
                }
                else if(item.date == 2) {
                    day2_arr.push(item);
                }
                else if(item.date == 3) {
                    day3_arr.push(item);
                }
            });
            day1_arr.sort(function(a, b){ return a.time-b.time });
            day2_arr.sort(function(a, b){ return a.time-b.time });
            day3_arr.sort(function(a, b){ return a.time-b.time });
            arr_check(day1_arr,day2_arr,day3_arr);
        }
    });

    $(".pr_day").click(function () {
        if (!$(this).hasClass("active")) {
            $(".pr_day").removeClass("active");
            $(this).addClass("active");
            var arr = $(this).index() + 1;
            if (!$(".pr_nav ul li.active").index()) {

                gen_html(eval("day" + arr + "_arr"));
            }
            else {
                console.log(eval("n_d" + arr + "_arr"));
                gen_html(eval("n_d" + arr + "_arr"));
            }

        }
    });
    var oldf = 0;
    $(".pr_nav ul li").click(function () {
        if (!$(this).hasClass("active")) {
            $(".pr_nav ul li").removeClass("active");
            $(this).addClass("active");
            var f = $(this).data("type");
            oldf = f;
            filter(f);
        }
    });

    $(document).on("click", ".pr_item_h p", function () {
        var f = $(this).data("type");
        console.log($(this).data("type"));
        if (f != oldf) {
            oldf = $(this).data("type");
            $(".pr_nav ul li").each(function () {
                if ($(this).data("type") == f) {
                    $(".pr_nav ul li").removeClass("active");
                    $(this).addClass("active");
                    filter(f);
                }
            })
        }

    });

    function filter(filter){
        if (filter) {
            n_d1_arr = filter_arr(day1_arr,filter);
            n_d2_arr = filter_arr(day2_arr,filter);
            n_d3_arr = filter_arr(day3_arr,filter);
            arr_check(n_d1_arr,n_d2_arr,n_d3_arr);
        }
        else {
            arr_check(day1_arr,day2_arr,day3_arr);
        }
    }

    function filter_arr(arr, filter) {
        var res;
        res = arr.filter(function (item) {
            return item.stream == filter;
        });

        return res;

    }

    function arr_check(arr1,arr2,arr3){
        $(".pr_day").css('display','none').removeClass("active");
        if(arr1.length) {
            $(".pr_day:first-child").css('display','block').addClass("active");
            gen_html(arr1);
            if (arr2.length) {
                $(".pr_day:nth-child(2)").css('display', 'block');
            }
            if(arr3.length) {
                $(".pr_day:nth-child(3)").css('display', 'block');
            }
        }
        else if (arr2.length) {
            $(".pr_day:first-child+*").css('display','block');
            if(!arr1.length) {
                $(".pr_day:first-child+*").addClass("active");
            }
            if(arr3.length) {
                $(".pr_day:nth-child(3)").css('display', 'block');
            }
            gen_html(arr2);
        }
        else if (arr3.length) {
            $(".pr_day:nth-child(3)").css('display','block');
            if(!arr1.length) {
                $(".pr_day:nth-child(2)").addClass("active");
            }
            gen_html(arr3);
        }
        else {
            $(".pr_body_box").html(`<h6>Нет видео</h6>`);
        }
    }

    function gen_html(arr) {
        var html = '';
        arr.forEach(function (item) {
            //console.log(item);
            html += `<div class="pr_item">
                    <div class="pr_item_h">
                        <p data-type="${item.stream}">${type[item.stream - 1]}</p>
                    </div>
                    <div class="pr_info">
                        <p>${time[item.time - 1]}</p> 
                    </div>
                    <div class="pr_speaker">
                        <p><a target="_blank" href="video?id=${item.id}&stream=${item.stream}">${item.name}</a></p>
                        <p>${item.description}</p>
                    </div>
                </div>`;
        });

        $(".pr_body_box").html(html);
        return html;
    }
});
