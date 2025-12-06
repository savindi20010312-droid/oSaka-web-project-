<?php
session_start();
include "connection.php";

$e = $_POST["e"];
$p = $_POST["p"];
$rememberme = $_POST["r"];

if(empty($e)){
    echo ("Please Enter Your Email Address.");
}else if(empty($p)){
    echo ("Please Enter Your Password.");
}else{

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$e."' AND `password`='".$p."'");
    $n = $rs->num_rows;

    if($n == 1){

        echo ("success");
        $d = $rs->fetch_assoc();
        $_SESSION["u"] = $d;

        if($rememberme == "true"){

            setcookie("email",$e,time()+(60*60*24*365));
            setcookie("password",$p,time()+(60*60*24*365));

        }else{

            setcookie("email","",-1);
            setcookie("password","",-1);

        }

    }else{
        echo ("Invalid Username or Password.");
    }

}

?>