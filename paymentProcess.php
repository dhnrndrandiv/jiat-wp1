<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["email"];

    $user_rs = Database::search("SELECT * FROM user INNER JOIN user_address ON user.email=user_address.user_email 
    JOIN city ON user_address.city_id=city.id JOIN district ON city.district_id=district.id 
    JOIN shipping_cost ON district.id=shipping_cost.district_id WHERE user.email='" . $email . "'");
    $user_data = $user_rs->fetch_assoc();

    $cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id 
    JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id 
    JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "' AND cart.select='" . "1" . "'");
    $cart_num = $cart_rs->num_rows;

    if ($user_rs->num_rows > 0) {
        if ($user_data["shipping_fee"] !== " ") {
            $shipping_fee = $user_data["shipping_fee"];
        }
    } else {
        $shipping_fee = Database::search("SELECT * FROM shipping_cost ORDER BY shipping_fee DESC")->fetch_assoc()["shipping_fee"];
    }

    $subtotal = 0;

    $x=0;
    $y=0;

    for ($y = 0; $y < $cart_num; $y++) {
        $cart_data = $cart_rs->fetch_assoc();
        $qty= ($cart_data["qty_s"] + $cart_data["qty_m"] + $cart_data["qty_l"]);
        $subtotal = $subtotal + ($cart_data["price"] - $cart_data["discount"]) * $qty;

        $x=$x+1;
        $y=$y+$qty;
    }


    if ($subtotal > 0) {
        $total=$subtotal + $shipping_fee;
    } 

    $merchant_id=getenv("PAYHERE_MERCHANT_ID") ?: "YOUR_PAYHERE_MERCHANT_ID";
    $order_id=date("ymdhi").rand(11111, 99999) ;
    $currency="LKR";


    $hash = strtoupper(
        md5(
            $merchant_id . 
            $order_id . 
            number_format($total, 2, '.', '') . 
            $currency .  
            strtoupper(md5(getenv("PAYHERE_MERCHANT_SECRET") ?: "YOUR_PAYHERE_MERCHANT_SECRET")) 
        ) 
    );

    $payment=array();
    
    $payment["sandbox"]=true;
    $payment["merchant_id"]=getenv("PAYHERE_MERCHANT_ID") ?: "YOUR_PAYHERE_MERCHANT_ID";
    $payment["first_name"]=$user_data["fname"];
    $payment["last_name"]=$user_data["lname"];
    $payment["email"]=$user_data["email"];
    $payment["phone"]=$user_data["mobile_number"];
    $payment["address"]=$user_data["address"];
    $payment["city"]=$user_data["city_name"];
    $payment["country"]="Sri Lanka";
    $payment["order_id"]=$order_id;
    $payment["items"]=$x." products, ".$y." items";
    $payment["currency"]=$currency;
    $payment["amount"]=number_format($total, 2, '.', '');
    $payment["hash"]=$hash;
    $payment["return_url"]="";
    $payment["cancel_url"]="";
    $payment["notify_url"]="";

    echo json_encode($payment);

}
