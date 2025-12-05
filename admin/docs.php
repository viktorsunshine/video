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
                    <li><a href="docs">Презентации</a></li>
                </ul>
            </nav>
            <div class="admin">
                <div class="upload_file">
                    <h2>Загрузить презентации</h2>
                    <form enctype="multipart/form-data" name="auploadfile" method="post" id="uploadDForm">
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
                    <h2>Презентации</h2>
                    <?php
                    $getUsers = "SELECT * FROM `docs`";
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
                                    <td><?php echo $result['speaker'] ?></td>
                                    <td><?php echo $result['info'] ?></td>
                                    <td><?php echo $result['day'] ?></td>
                                    <td><?php echo $result['time'] ?></td>
                                    <td><?php
                                        $stream = $result['stream'];
                                        echo $type_arr[$stream-1]; ?></td>
                                    <td>
                                        <p><a href="deleteDoc.php?id=<?=$result['id']?>" class="deleteUser">Удалить</a></p>
                                    </td>

                                    <?php
                                    ?>
                                </tr>
                                <?php
                            }
                            ?>

                            </tbody>
                        </table>
                        <p style="padding: 20px 0;"><a href="deleteAllDocs.php" class="btn btn-danger">Удалить все видеозаписи</a></p>
                        <?php
                    }
                    else {
                        echo "<p>Презентаций в системе не обнаружено</p>";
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
