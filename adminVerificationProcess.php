<?php

include "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if(isset($_POST["e"])){

    $e = $_POST["e"];

    $admin_rs = Database::search("SELECT * FROM `admin` WHERE `email`='".$e."'");
    $admin_num = $admin_rs->num_rows;

    if($admin_num > 0){

        $code = uniqid();

        Database::iud("UPDATE `admin` SET `vcode`='".$code."' WHERE `email`='".$e."'");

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
        $bodyContent = '<h1 style="color:orange;">Your Verification Code is '.$code.'</h1>';
        $mail->Body    = $bodyContent;

        if (!$mail->send()) {
            echo 'Verification code sending failed.';
        } else {
            echo 'Success';
        }

    }else{
        echo ("You are not a valid user.");
    }

}else{
    echo ("Email field should not be empty.");
}

?>