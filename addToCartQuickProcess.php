<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];
    $stock_id = $_POST["stock_id"];

    $rs = Database::search("SELECT* FROM `cart` WHERE `user_email`='" . $email . "' AND `stock_id`='" . $stock_id . "'");
    $n = $rs->num_rows;
    $d = $rs->fetch_assoc();

    if ($n == 1) {
        echo "success";
    } else {

        Database::iud("INSERT INTO `cart` (`user_email`,`stock_id`,`qty_s`,`qty_m`,`qty_l`) VALUES ('" . $email . "','" . $stock_id . "','" . 0 . "','" . 0 . "','" . 0 . "')");
        echo "success";
    }
} else {
    echo "login";
}
