<?php

include "connection.php";

include "SMTP.php";
include "PHPMailer.php";
include "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if(isset($_GET["e"])){

    $e = $_GET["e"];

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$e."'");
    $n = $rs->num_rows;

    if($n == 1){

        $code = uniqid();
        Database::iud("UPDATE `user` SET `verification_code`='".$code."' WHERE `email`='".$e."'");

        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'savindiliyanage328190@gmail.com';
        $mail->Password = 'hybb girq szzx doit';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom('savindiliyanage328190@gmail.com', 'Reset Password');
        $mail->addReplyTo('savindiliyanage328190@gmail.com', 'Reset Password');
        $mail->addAddress($e);
        $mail->isHTML(true);
        $mail->Subject = 'oSaka Forgot password Verification Code';
        $bodyContent ='<h1 style="color:blue;">Your Verification Code is '.$code.'</h1>';
        $mail->Body    = $bodyContent;

        if(!$mail->send()){
            echo 'Verification code sending failed.';
        }else{
            echo 'Success';
        }

    }else{
        echo ("Invalid Email Address.");
    }

}else{
    echo ("Please enter your Email Address in Email Field.");
}

?>