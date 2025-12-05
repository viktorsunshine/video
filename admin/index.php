<?php
if (!empty($_POST["admin_name"]) && !empty($_POST["admin_pw"]) ) {
    setcookie("admin_name",$_POST["admin_name"],0,"/video2024");
    setcookie("admin_pw",$_POST["admin_pw"],0,"/video2024");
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
    
<?php if ( $admin_name != 'admin' || $admin_pw != '80DcBl2zfV') { ?>
    <div class="entry_wrapper">
        <div class="entry_inner">
            <div class="container">
                <div class="entry_box">
                    <h4>Для продолжения работы войдите в админ панель:</h4>
                    <form method="post">
                        <div class="input_wrap">
                            <input type="text" required name="admin_name">
                        </div>
                        <div class="input_wrap">
                            <input type="password" required name="admin_pw">
                        </div>
                        <div class="input_wrap">
                            <input type="submit" class="success" value="Войти">
                        </div>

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
			<h1 style="color: red;">Питерский промпт</h1>
            <div class="admin">
                <div class="admin_text">
                    <h2>Инструкция</h2>
                    <p>В таблице "Пользователи" отображается список пользователей ( статус которых оплачен,
                        либо добавленных в ручную ) допущенных к просмотру трансляций/видеозаписей конференеций.</p>
                    <p>В блоке "Загрузить пользователей" выбираете файл xls/xlsx формата ( который вам выдет Timepad ) и загружаете,
                        в базу добавляются пользователи у которых "статут оплаты" стоит "оплачен". </p>
                    <p>В блоке "Добавить пользователя" можно добавить пользователя вручную. Обязательное поле e-mail.</p>
                </div>

                <div class="users_block" id="users">
                    <h2>Пользователи</h2>
                    <?php
                    $getUsers = "SELECT * FROM `users`";
                    $results = DB::conn()->SELECT($getUsers);
                    if ($results) {
                        //print_r($results);
                        ?>
                        <table id="example" class="table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>№</th>
                                <th>Фамилия</th>
<!--                                <th>Имя</th>-->
                                <th>Эл. адрес</th>
                                <th>Пароль</th>
<!--                                <th>Доступ</th>-->
                                <th>Управление</th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php

                                $i = 0;
                                foreach ($results as $result)
                                {
                                    ?>
                                    <tr>
                                    <?php
                                        $i++;
                                        ?>

                                        <td><?php echo $i ?></td>
                                        <td><?php echo $result['name']." ".$result['surname'] ?></td>
<!--                                        <td>--><?php //echo $result['surname'] ?><!--</td>-->
                                        <td><?php echo $result['email'] ?></td>
                                        <td><?php echo $result['password'] ?></td>
                                        <!--<td><?php echo $result['access'] == 0 ? 'ЧАСТИЧНЫЙ' : 'ПОЛНЫЙ' ?></td>-->
                                        <td>
                                            <p><a href="javascript:void(0)" class="send_one" rel="<?=$result['id']?>">Отправить доступы</a></p>
                                            <p><a href="deleteUser.php?id=<?=$result['id']?>" class="deleteUser">Удалить</a></p>
                                        </td>

                                        <?php
                                    ?>
                                    </tr>
                                     <?php
                                }
                                ?>

                            </tbody>
                        </table>


                        <p><a href="deleteAllUsers.php"  class="error">Удалить всех пользователей</a></p>
                        <?php
                    }
                    else {
                        echo "<p>Пользователей в системе не обнаружено</p>";
                    }
                    ?>
                </div>
                <div class="add_user">
                    <h2>Добавить пользователя</h2>
                    <form id="addUser" action="addUser.php">
                        <div class="input_wrap">
                            <p>Фамилия</p>
                            <input type="text" name="surname">
                        </div>
                        <div class="input_wrap">
                            <p>Имя</p>
                            <input type="text" name="name">
                        </div>
                        <div class="input_wrap">
                            <p>Эл. адрес</p>
                            <input type="text" name="mail">
                        </div>
                        <div class="input_wrap">
                            <p>Пароль</p>
                            <input type="text" name="password" value="<?=generatePassword(5)?>">
                        </div>
<!--                        <div class="input_wrap">-->
<!--                            <label class="checkbox">-->
<!--                                <input type="checkbox" name="access" value="1">-->
<!--                                <i></i>-->
<!--                                Полный доступ-->
<!--                            </label>-->
<!--                        </div>-->
                        <div class="input_wrap">
                            <input type="submit" value="Добавить" class="success">
                        </div>
                    </form>
                </div>
                <div class="upload_file">
                    <h2>Загрузить пользователей</h2>
                    <form enctype="multipart/form-data" name="auploadfile" method="post" id="uploadForm">
                        <div class="input_line">
                            <div class="input_wrap">
                                <label class="file">
                                    Добавить файл
                                    <input type="file" id="file" name="file">
                                </label>
                            </div>
<!--                            <div class="input_wrap">-->
<!--                                <label class="checkbox">-->
<!--                                    <input type="checkbox" name="access" value="1">-->
<!--                                    <i></i>-->
<!--                                    Полный доступ-->
<!--                                </label>-->
<!--                            </div>-->
                            <div class="input_wrap">
                                <input type="submit" class="success" value="Загрузить">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="send_all">
                    <h2>Выгрузить пользователей в Mailganer</h2> 
                        <span style="color:red;">Отменить действие невозможно.</span></p>
                <?php if($results) {
                    ?> 


                        <form id="sendAll">
                            ID списка: 
                            <input type="text" name="listid" value="59940" required style="padding: 0 8px; font: 14px/16px OpenSansRegular; letter-spacing: .5px; border: 1px solid #DDD; border-radius: 2px; height: 32px;">
                            <div class="input_wrap">
                                <label class="checkbox">
                                    <input type="checkbox" name="control" value="1">
                                    <i></i>
                                    Подверждение
                                </label>
                            </div>
                            <div class="input_wrap">
                                <input type="submit" class="success" value="Выгрузить">
                            </div>
                        </form>

                    <?php
                }
                else {
                    echo "<p>Невозможно выполнить рассылку доступов, пользователей нет.</p>";
                }
                ?>
                </div>

                <h2>Выгрузить пользователей в .csv</h2>  
                <div class="input_wrap" style="margin-bottom: 100px;">
                    <a href="/video2024/admin/export_users.php" target="_blank"><button type="button" class="success">Выгрузить</button></a>
                </div> 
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
<script src="js/jquery.js"></script>
<script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="js/bootstrap.min.js"></script>
<script type="text/javascript" src="js/toastr.min.js"></script>
<script type="text/javascript" src="js/app.js"></script>
<script>

</script>
<?php handle_errors();?>
</body>
</html>
