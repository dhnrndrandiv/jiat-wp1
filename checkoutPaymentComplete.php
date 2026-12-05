<?php

include "connection.php";
session_start();
$user = $_SESSION["u"];

if (isset($_POST["payment"])) {

    $payment = json_decode($_POST["payment"], true);

    $email = $_SESSION["u"]["email"];

    $user_rs = Database::search("SELECT * FROM user INNER JOIN user_address ON user.email=user_address.user_email JOIN city ON user_address.city_id=city.id JOIN district ON city.district_id=district.id JOIN shipping_cost ON district.id=shipping_cost.district_id WHERE user.email='" . $email . "'");
    $user_data = $user_rs->fetch_assoc();

    $cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "' AND cart.select='" . "1" . "'");
    $cart_num = $cart_rs->num_rows;

    $shipping_fee = $user_data["shipping_fee"];

    $subtotal = 0;

    for ($y = 0; $y < $cart_num; $y++) {

        $cart_data = $cart_rs->fetch_assoc();
        $subtotal = $subtotal + ($cart_data["price"] - $cart_data["discount"]) * ($cart_data["qty_s"] + $cart_data["qty_m"] + $cart_data["qty_l"]);
    }

    $total = $subtotal + $shipping_fee;

    Database::iud("INSERT INTO `order`(`id`,`user_email`,`address`,`shipping_cost`,`total`) VALUES ('" . $payment["order_id"] . "','" . $email . "','" . ($user_data["address"] . ", " . $user_data["city_name"] . ", " . $user_data["district_name"] . ", " . $user_data["postal_code"]) . "','" . $shipping_fee . "','" . $total . "')");

    $cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "' AND cart.select='" . "1" . "'");
    $cart_num = $cart_rs->num_rows;

    for ($y = 0; $y < $cart_num; $y++) {

        $cart_data = $cart_rs->fetch_assoc();
        $qty = ($cart_data["qty_s"] + $cart_data["qty_m"] + $cart_data["qty_l"]);
        $subtotal1 = ($cart_data["price"] - $cart_data["discount"]) * $qty;

        Database::iud("INSERT INTO `invoice`(`order_id`,`stock_id`,`qty_s`,`qty_m`,`qty_l`,`subtotal`) VALUES ('" . $payment["order_id"] . "','" . $cart_data["stock_id"] . "','" . $cart_data["qty_s"] . "','" . $cart_data["qty_m"] . "','" . $cart_data["qty_l"] . "','" . $subtotal1 . "' )");

        Database::iud("UPDATE `stock` SET `qty`='" . ($cart_data["qty"] - $qty) . "' , `size_s_qty`='" . ($cart_data["size_s_qty"] - $cart_data["qty_s"]) . "' ,`size_m_qty`='" . ($cart_data["size_m_qty"] - $cart_data["qty_m"]) . "', `size_l_qty`='" . ($cart_data["size_l_qty"] - $cart_data["qty_l"]) . "', `sells`='" . ($cart_data["sells"] + $qty) . "' WHERE stock.id='" . $cart_data["stock_id"] . "'");
    }

    Database::iud("DELETE FROM `cart` WHERE user_email='" . $email . "' AND `select`='" . "1" . "' ");

    echo "success";
}
