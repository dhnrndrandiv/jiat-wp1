<?php

session_start();

require "connection.php";

$email = $_POST["email"];
$new_password = $_POST["new_password"];
$verify = $_POST["verify1"];

$rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND  `verification_code`='" . $verify . "'");

$n = $rs->num_rows;

if ($n == 1) {

    Database::iud("UPDATE `user` SET `password` = '".$new_password."' WHERE `email`= '".$email."' ");
    
    echo "success";
} else {
    echo "wrong";
}

