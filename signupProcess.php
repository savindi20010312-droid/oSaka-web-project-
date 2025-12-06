<?php
include "connection.php";

$u = $_POST["u"];
$e = $_POST["e"];
$p = $_POST["p"];
$mobile = $_POST["m"];
$gender = $_POST["g"];

if(empty($u)){
    echo ("Please Enter Your First Name.");
}else if(strlen($u) > 50){
    echo ("First Name Must Contain LOWER THAN 50 characters.");
}else if(empty($e)){
    echo ("Please Enter Your Email Address.");
}else if(strlen($e) > 100){
    echo ("Email Address Must Contain LOWER THAN 100 characters.");
}else if(!filter_var($e,FILTER_VALIDATE_EMAIL)){
    echo ("Invalid Email Address.");
}else if(empty($p)){
    echo ("Please Enter Your Password.");
}else if(strlen($p) < 5 || strlen($p) > 20){
    echo ("Password Must Contain 5 to 20 Characters.");
}else if(empty($mobile)){
    echo ("Please Enter Your Mobile Number.");
}else if(strlen($mobile) != 10){
    echo ("Mobile Number Must Contain 10 characters.");
}else if(!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/",$mobile)){
    echo ("Invalid Mobile Number.");
}else{

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$e."'OR `mobile`='".$mobile."'");
    $n = $rs->num_rows;

    if($n > 0){
        echo ("User with the same Email Address or same Mobile Number already exists.");
    }else{

        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `user`
        (`username`,`email`,`password`,`mobile`,`joined_date`,`gender_gender_id`,`status_status_id`) VALUES 
        ('".$u."','".$e."','".$p."','".$mobile."','".$date."','".$gender."','1')");

        echo ("success");

    }

}
?>