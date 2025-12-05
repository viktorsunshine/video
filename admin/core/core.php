<?php
/**
 * Created by PhpStorm.
 * User: admin
 * Date: 07.02.2017 
 * Time: 17:35
 */
require "DB.php";
require "mail/PHPMailerAutoload.php";
require "mail/leadersend/inc/Leadersend.class.php"; 

function generatePassword($length = 5) {
    $chars = 'abcdefghjkmnopqrstuvwxyzABCDEFGHJKMNOPQRSTUVWXYZ0123456789';
    $count = mb_strlen($chars);
    for ($i = 0, $result = ''; $i < $length; $i++) {
        $index = rand(0, $count - 1);
        $result .= mb_substr($chars, $index, 1);
    }
    return $result;
}


function sendMail($email,$text) {

    $from = 'sender@spbprompt.ru';
    $from_name = 'Питерский промпт'; 
    $from_pass = 'Ufpbgf22UChgUtxuCdse'; 
  
  $mail = new PHPMailer();
  $mail->CharSet = 'UTF-8';
  $mail->isSMTP();
  $mail->Host = 'smtp.mail.ru';
  $mail->SMTPAuth = true;
  $mail->Username = $from;   
  $mail->Password = $from_pass;        
  $mail->SMTPSecure = 'ssl'; 
  $mail->Port = 465;
  $mail->setFrom($from,$from_name);
    
  $subject = 'Видеозаписи конференции «Питерский промпт»';
   
  $mail->addAddress($email); 
  
  $mail->Subject = $subject;
  
  $mail->msgHTML($text);
  
  $m = $mail->send();
  
  return $m;
  
}


function sendM($mail,$text){
    $apikey = 'd93f1398cc54199d22b6515f84aa52c7'; // specify your key
    $LS = new Leadersend($apikey);

    $request = array(
        'subject' => 'Видеозаписи конференции «Суровый Питерский SMM. ЭПИЗОД X»', // required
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


function sendDasha($mail, $text) {

    $apikey = "18732a9fa8f45e2aac77dd723cd7b866";
    $subject = "Видеозаписи конференции «Суровый Питерский SMM. ЭПИЗОД X»";
    $from = "info@smmconfa.ru";
    $fields = [
        'method' => 'transactional.send',
        'api_key' => $apikey,
        'subject' => $subject,
        'from_email' => $from,
        'from_name' => 'Суровый Питерский SMM',
        'to' => $mail,
        'message' => $text
    ];
    $url = "https://api.dashamail.com/";

    $fields_string = http_build_query($fields);
    $ch = curl_init();
    curl_setopt($ch,CURLOPT_URL, $url);
    curl_setopt($ch,CURLOPT_POST, true);
    curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);
    $response = json_decode($result);
    if($response->response->msg->err_code == 0 && $response->response->data->transaction_id) {
        $res = $response->response->data->transaction_id;
    }
    else {
        $res = $response;
    }
    return $res;
}

function send($whom,$text) {
    $mail = new PHPMailer();
//    $mail->SMTPDebug = 3;
    $mail->CharSet = "UTF-8";
    $mail->Subject = "Видеозаписи конференции «Суровый Питерский SMM. ЭПИЗОД X»";
    $mail->addAddress($whom);
    $mail->setFrom("info@markevent.ru", "Системный SMM 2024");
    $mail->msgHTML($text);
    $m = $mail->send();
    return $m;
}


function handle_errors(){
    if (!empty($_GET['msg'])) {
        $msg = $_GET['msg'];
        if (empty($_GET['msg_type'])) {
            $msg_type = "success";
        }
        else {
            $msg_type = $_GET['msg_type'];
        }
        ?>
        <script>
            $(document).ready(function(){
                toastr.<?=$msg_type;?>("<?=$msg?>");
            })
        </script>
        <?php
    }
    else {
        //echo "error";
    }
}