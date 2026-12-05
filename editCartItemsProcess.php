<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];
    $stock_id = $_POST["stock_id"];
    $qty_s = $_POST["qty_s"];
    $qty_m = $_POST["qty_m"];
    $qty_l = $_POST["qty_l"];

    Database::iud("UPDATE `cart` SET `qty_s` = '" . $qty_s . "',`qty_m` = '" . $qty_m . "',`qty_l` = '" . $qty_l . "'  
    WHERE `stock_id`= '" . $stock_id . "' AND `user_email`='". $email ."' ");
    echo "success";
}
