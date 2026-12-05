<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];

    $user_rs = Database::search("SELECT * FROM user INNER JOIN user_address ON user.email=user_address.user_email JOIN city ON user_address.city_id=city.id JOIN district ON city.district_id=district.id JOIN shipping_cost ON district.id=shipping_cost.district_id WHERE user.email='" . $email . "'");
    $user_data = $user_rs->fetch_assoc();

    $cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "' AND cart.select='" . "1" . "'");
    $cart_num = $cart_rs->num_rows;

    if ($user_rs->num_rows > 0) {
        if ($user_data["shipping_fee"] !== " ") {
            $shipping_fee = $user_data["shipping_fee"];
        }
    }else{
        $shipping_fee=Database::search("SELECT * FROM shipping_cost ORDER BY shipping_fee DESC")->fetch_assoc()["shipping_fee"];
    }

    $subtotal = 0;

    for ($y = 0; $y < $cart_num; $y++) {
        $cart_data = $cart_rs->fetch_assoc();
        $subtotal = $subtotal + ($cart_data["price"] - $cart_data["discount"]) * ($cart_data["qty_s"] + $cart_data["qty_m"] + $cart_data["qty_l"]);
    }


    if ($subtotal > 0) {

        echo "$" . $subtotal+$shipping_fee;
    } else {
        echo "-";
    }
}
