<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 07.02.2017 
 * Time: 18:30
 */
ini_set('max_execution_time', 100000); //300 seconds = 5 minutes

require "core/mail/leadersend/inc/Leadersend.class.php";
function sendM($mail,$text){

    $apikey = 'd93f1398cc54199d22b6515f84aa52c7'; // specify your key
    $LS = new Leadersend($apikey);

    $request = array(
        'subject' => 'Важная информация для офлайн-участников!', // required
        'from'    => array( // required. A sender’s information
            'name'  => 'Суровый Питерский SMM',
            'email' => 'info@smmconfa.ru'
        ),
        'to' => array(
            array(
                'email' => $mail
            )
        ),
        'html'       => $text, // email's HTML content
        'auto_plain' => true, // automatically generate a text part for the messages of HTML part
        'signing_domain' => 'smmconfa.ru' // required
    );
    $response = $LS->messagesSend($request);
    if ($LS->errorCode){
        return printf("Error (%s): %s", $LS->errorCode, $LS->errorMessage);
    }
    else {
//        $response = $LS->messagesSend($request);
        return $response;
    }
}

    /*$results = [
        "barbakov@gmail.com",
        "v490on@gmail.com",
        "xeim@mail.ru",
        "artil7@yandex.ru"
    ];*/
   $results = ["ioanna_chernova@mail.ru",
        "fomicheva.la@yandex.ru",
        "m.jenson@ya.ru",
        "info@otvinta59.ru",
        "writer@milchakova.ru",
        "efremowa_e@mail.ru",
        "premydrya@mail.ru",
        "mok_mary@mail.ru",
        "salinatv@mail.ru",
        "sverchok-83@mail.ru",
        "89522474675@list.ru",
        "antoxa1512@gmail.com",
        "a.a.soldaeva@gmail.com",
        "superfunduk@narod.ru",
        "kalianov_gv@bk.ru",
        "Daria-pronyshkina@yandex.ru",
        "dizbadman@ya.ru",
        "smi_2003@mail.ru",
        "a.leonidovaa@gmail.com",
        "atribut3@gmail.com",
        "osubbotina@grundfos.com",
        "julia_baronina@mail.ru",
        "raisa-81@mail.ru",
        "Sedyh_sofy@mail.ru",
        "belosludseva_m@mail.ru",
        "smm@yarmetro.ru",
        "neo-felis@mail.ru",
        "Maria@titiqaqa.ru",
        "nastya@donorsearch.org",
        "luchajy@maxi-net.ru",
        "Smm-bee@mail.ru",
        "Yv.medvedeva1@gmail.com",
        "asguchek@yandex.ru",
        "evfomicheva@inbox.ru",
        "Tov24@icloud.com",
        "kk.smm@mail.ru",
        "er@smolrosa.ru",
        "mitasov@russmm.ru",
        "bogach-anya@mail.ru",
        "d.savaderova@gmail.com",
        "marikadem79@gmail.com",
        "e.svetlitskya@mail.ru",
        "kelembet93@yandex.ru",
        "v.juikov@alexfitness.ru",
        "Maria-personal@mail.ru",
        "iniessa1996@mail.ru",
        "valentinovacc@gmail.com",
        "obubas@komilfocentr.ru",
        "a.v.ushanova@gmail.com"];

    $i=0;
    $j=0;
    //var_dump($results);
    foreach ($results as $result) {
        $mail = $result;

        $text = file_get_contents('pismo/index.html' );

        $m = sendM($mail,$text);
        if (!$m){
            $j++;
        } else {
            $i++;
        }
    }
//    $m = sendM("barbakov@gmail.com","Письма с данными для входа успешно разосланы $i пользователям и отвалилось у $j пользователей");
//    $m = sendM("barbakov@gmail.com","Письма с данными для входа успешно разосланы $i пользователям  и отвалилось у $j пользователей");
    $reply = array(
        "msg"=>"Письма с данными для входа успешно разосланы $i пользователям и отвалилось у $j пользователей",
        "msg_type"=>"success"
    );

echo json_encode($reply);