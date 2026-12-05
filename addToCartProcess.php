<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];
    $product_id = $_POST["product_id"];
    $stock_id = $_POST["stock_id"];
    $size = $_POST["size"];
    $qty = $_POST["qty"];


    $stock_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id 
    JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE stock.id='" . $stock_id . "' ");
    $stock_num = $stock_rs->num_rows;
    $stock_data = $stock_rs->fetch_assoc();

    $rs = Database::search("SELECT* FROM `cart` WHERE `user_email`='" . $email . "' AND `stock_id`='" . $stock_id . "'");
    $n = $rs->num_rows;
    $d = $rs->fetch_assoc();

    if ($n == 1) {
        if ($size == "s") {
            $qty_left = $stock_data["size_s_qty"];

            if ($qty_left <= ($d["qty_s"] + $qty)) {
                $t_qty = $qty_left;
            } else {
                $t_qty = $d["qty_s"] + $qty;
            }
            Database::iud("UPDATE `cart` SET `qty_s` = '" . $t_qty . "' WHERE `user_email`='" . $email . "' AND `stock_id`='" . $stock_id . "'");
        } else if ($size == "m") {
            $qty_left = $stock_data["size_m_qty"];

            if ($qty_left <= ($d["qty_m"] + $qty)) {
                $t_qty = $qty_left;
            } else {
                $t_qty = $d["qty_m"] + $qty;
            }
            Database::iud("UPDATE `cart` SET `qty_m` = '" . $t_qty . "' WHERE `user_email`='" . $email . "' AND `stock_id`='" . $stock_id . "'");
        } else if ($size == "l") {
            $qty_left = $stock_data["size_l_qty"];

            if ($qty_left <= ($d["qty_l"] + $qty)) {
                $t_qty = $qty_left;
            } else {
                $t_qty = $d["qty_l"] + $qty;
            }
            Database::iud("UPDATE `cart` SET `qty_l` = '" . $t_qty . "' WHERE `user_email`='" . $email . "' AND `stock_id`='" . $stock_id . "'");
        }
    } else {

        if ($size == "s") {
            Database::iud("INSERT INTO `cart` (`user_email`,`stock_id`,`qty_s`,`qty_m`,`qty_l`) 
            VALUES ('" . $email . "','" . $stock_id . "','" . $qty . "','" . 0 . "','" . 0 . "')");
        } else if ($size == "m") {
            Database::iud("INSERT INTO `cart` (`user_email`,`stock_id`,`qty_s`,`qty_m`,`qty_l`) 
            VALUES ('" . $email . "','" . $stock_id . "','" . 0 . "','" . $qty . "','" . 0 . "')");
        } else if ($size == "l") {
            Database::iud("INSERT INTO `cart` (`user_email`,`stock_id`,`qty_s`,`qty_m`,`qty_l`) 
            VALUES ('" . $email . "','" . $stock_id . "','" . 0 . "','" . 0 . "','" . $qty . "')");
        }
    }
    echo "success";
} else {
    echo "login";
}
