<?php
if (!empty($_POST["admin_name"]) && !empty($_POST["admin_pw"]) ) {
    setcookie("admin_name",$_POST["admin_name"],0,"/");
    setcookie("admin_pw",$_POST["admin_pw"],0,"/");
    header("Location: ");
}
$admin_name = $_COOKIE['admin_name'];
$admin_pw = $_COOKIE['admin_pw'];
require "core/core.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Панель управления</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/toastr.css" rel="stylesheet">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<?php
if ( $admin_name != 'admin' && $admin_pw != 'n4t4!2020') {
    ?>
    <div class="entry_wrapper">
        <div class="entry_inner">
            <div class="container">
                <div class="entry_box">
                    <p>Для продолжения работы войдите в админ панель:</p>
                    <form method="post">
                        <input type="text" required name="admin_name">
                        <input type="password" required name="admin_pw">
                        <input type="submit">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}
else {

    ?>
    <div class="admin_block">
        <div class="container">
            <nav>
                <ul>
                    <li><a href="index">Пользователи</a></li>
                    <li><a href="videos">Видеозаписи</a></li> 
                </ul>
            </nav>
            <div class="admin">
                <div style="display: none;" class="add_video">
                    <h2>Добавить видео</h2>
                    <form action="addVideo.php">
                        <div class="input_wrap">
                            <p>Название/Спикер</p>
                            <input type="text" name="name">
                        </div>
                        <div class="input_wrap">
                            <p>id видеозаписи</p>
                            <input type="text" name="id">
                        </div>
                        <div class="input_wrap">
                            <p>Описание</p>
                            <textarea name="description"></textarea>
                        </div>
                        <div class="input_wrap">
                            <p>День</p>
                            <select name="date" id="day_select">
                                <option value="1">19 октября</option>
                                <option value="2">20 октября</option>
                            </select>
                        </div>
                        <div class="input_wrap">
                            <p>Время</p>
                            <select name="time">
                                <option value="1">11:00—12:00</option>
                                <option value="2">12:30—13:30</option>
                                <option value="3">14:00—15:00</option>
                                <option value="4">16:00—17:00</option>
                                <option value="5">17:30—18:30</option>
                                <option value="6">19:00—21:00</option>
                            </select>
                        </div>

                        <div class="input_wrap">
                            <p>Зал</p>
                            <select name="stream">
                                <option value="1">1 зал</option>
                                <option value="2">2 зал</option>
                                <option value="3">3 зал</option>
                                <option value="4">4 зал</option>
                                <option value="5">5 зал</option>
                                <option value="6">6 зал</option>
                                <option value="7">7 зал</option>
                            </select>
                        </div>
                        <div class="input_wrap">
                            <input type="submit" value="Добавить" class="success">
                        </div>
                    </form>
                </div>
                <div class="upload_file">
                    <h2>Загрузить видеозаписи</h2>
                    <form enctype="multipart/form-data" name="auploadfile" method="post" id="uploadVForm">
                        <div class="input_line">
                            <div class="input_wrap">
                                <label class="file">
                                    Добавить файл
                                    <input type="file" id="file" name="file">
                                </label>
                            </div>
                            <div class="input_wrap">
                                <input type="submit" class="success" value="Загрузить">
                            </div>
                        </div>
                    </form>
                </div>

                <div class="videos_list">
                    <h2>Видеозаписи</h2>
                    <?php
                    $getUsers = "SELECT * FROM `videos`";
                    $results = DB::conn()->SELECT($getUsers);
                    if ($results) {
                        //print_r($results);
                        ?>
                        <table id="example" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <td>№</td>
                                <td>Название</td>
                                <td>Описание</td>
                                <td>День</td>
                                <td>Время</td>
                                <td>Поток</td>
                                <td>Действия</td>
                            </tr>
                            </thead>

                            <tbody>
                            <?php

                            $type_arr = [
                                "ВКОНТАКТЕ",
                                "КОМПЛЕКСНЫЙ SMM-1",
                                "ТРЕНДЫ",
                                "ПОДКАСТЫ",
                                "МЕССЕНДЖЕРЫ",
                                "КОМПЛЕКСНЫЙ SMM-2",
                                "SMM КАК БИЗНЕС",
                                "",
                                "ПАРТНЕРСКИЙ ПОТОК"
                            ];

                            $i = 0;
                            foreach ($results as $result)
                            {
                                ?>
                                <tr>

                                    <?php
                                    $i++;
                                    ?>

                                    <td><?php echo $i ?></td>
                                    <td><?php echo $result['name'] ?></td>
                                    <td><?php echo $result['description'] ?></td>
                                    <td><?php echo $result['date'];?></td>
                                    <td><?php echo $result['time']; ?></td>
                                    <td><?php echo $result['stream'];?></td>
                                    <td>
                                        <p><a href="deleteVideo.php?id=<?=$result['id']?>" class="deleteUser">Удалить</a></p>
                                    </td>

                                    <?php
                                    ?>
                                </tr>
                                <?php
                            }
                            ?>

                            </tbody>
                        </table>
                        <p style="padding: 20px 0;"><a href="deleteAllVideos.php" class="btn btn-danger">Удалить все видеозаписи</a></p>
                        <?php
                    }
                    else {
                        echo "<p>Видеозаписей в системе не обнаружено</p>";
                    }
                    ?>

            </div>
        </div>
    </div>
    <?php
}
?>

<div class="loader_wrapper">
    <div class="loader_inner">
        <div class="loader">
            <div class="windows8">
                <div class="wBall" id="wBall_1">
                    <div class="wInnerBall"></div>
                </div>
                <div class="wBall" id="wBall_2">
                    <div class="wInnerBall"></div>
                </div>
                <div class="wBall" id="wBall_3">
                    <div class="wInnerBall"></div>
                </div>
                <div class="wBall" id="wBall_4">
                    <div class="wInnerBall"></div>
                </div>
                <div class="wBall" id="wBall_5">
                    <div class="wInnerBall"></div>
                </div>
            </div>
            <p></p>
        </div>
    </div>
</div>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="js/bootstrap.min.js"></script>
<script type="text/javascript" src="js/toastr.min.js"></script>
<script type="text/javascript" src="js/app.js"></script>
<?php handle_errors();?>
</body>
</html>
