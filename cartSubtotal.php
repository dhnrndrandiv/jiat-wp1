<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];

    $cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "' AND cart.select='"."1"."'");
    $cart_num = $cart_rs->num_rows;

    $subtotal=0;

    for ($y = 0; $y < $cart_num; $y++) {
        $cart_data = $cart_rs->fetch_assoc();
        $subtotal= $subtotal + ($cart_data["price"] - $cart_data["discount"]) * ($cart_data["qty_s"] + $cart_data["qty_m"] + $cart_data["qty_l"]);
    }

    
    if ($subtotal > 0) {

        echo $subtotal;

    } else {
        echo "0";
    }


}
