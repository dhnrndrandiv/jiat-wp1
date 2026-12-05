<?php

session_start();

if(isset($_SESSION["u"])){

    $_SESSION["u"] = null;
    session_destroy();

    setcookie("login_status", "", -1);

    echo ("success");

}

?>