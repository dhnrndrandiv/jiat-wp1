<?php

session_start();

require "connection.php";

$email = $_POST["email"];
$password = $_POST["password"];

$rememberme = $_POST["rememberme"];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("email_is_not_valid");
} else {
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND 
    `password`='" . $password . "'");

    $n = $rs->num_rows;



    if ($n == 1) {
        $account_status = Database::search("SELECT * FROM `user` WHERE `email` = '" . $email . "' ")->fetch_assoc()['account_status_id'];

        if ($account_status == 1) {

            $d = $rs->fetch_assoc();
            $_SESSION["u"] = $d;

            if ($rememberme == "true") {
                setcookie("email", $email, time() + (60 * 60 * 24 * 365));
                setcookie("password", $password, time() + (60 * 60 * 24 * 365));
                setcookie("login_status",1 , time() + (60 * 60 * 24 * 365));
            } else {
                setcookie("email", "", -1);
                setcookie("password", "", -1);
                setcookie("login_status","", -1);
            }
            echo ("success");
        }else{
            echo "verify";
        }
    } else {
        echo "wrong";
    }
}
