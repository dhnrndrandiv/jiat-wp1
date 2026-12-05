<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];
    $select = $_POST["select"];
    $stock_id = $_POST["stock_id"];

    if ($select == "true") {
        Database::iud("UPDATE `cart` SET `select` = '" . "1" . "' WHERE `stock_id`= '" . $stock_id . "' 
        AND `user_email`='". $email ."' ");
        echo "success";
    } else {
        Database::iud("UPDATE `cart` SET `select` = '" . "0" . "' WHERE `stock_id`= '" . $stock_id . "' 
        AND `user_email`='". $email ."' ");
        echo "success";
    }
}
