<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];
    $stock_id = $_POST["stock_id"];

    Database::iud("DELETE FROM `cart` WHERE `stock_id`= '" . $stock_id . "' AND `user_email`='". $email ."' ");
    echo "success";
}
