<?php

include "connection.php";

$e = $_POST["e"];
$newpw = $_POST["n"];
$retypepw = $_POST["r"];
$vcode = $_POST["v"];

if($newpw != $retypepw){
    echo ("Password does not match.");
}else{

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$e."' AND `verification_code`='".$vcode."'");
    $num = $rs->num_rows;

    if($num == 1){

        Database::iud("UPDATE `user` SET `password`='".$retypepw."' WHERE `email`='".$e."'");
        echo ("success");

    }else{
        echo ("Invalid Email Address or Verification Code");
    }

}

?>