<?php
session_start();
require "connection.php";
if (isset($_COOKIE["email"]) && isset($_COOKIE["password"]) && isset($_COOKIE["login_status"])) {
    $e = $_COOKIE["email"];
    $p = $_COOKIE["password"];

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $e . "' AND `password`='" . $p . "'");

    $n = $rs->num_rows;

    if ($n == 1) {
        $d = $rs->fetch_assoc();
        $_SESSION["u"] = $d;
    }
}
if (isset($_SESSION["u"])) {
    $email = $_SESSION["u"]["email"];
} else {
    header("Location: login.php");
    setcookie("plink", $_SERVER['REQUEST_URI'], time() + (60 * 60));
}
$cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "'");
$cart_num = $cart_rs->num_rows;

$user_rs = Database::search("SELECT * FROM user INNER JOIN user_address ON user.email=user_address.user_email JOIN city ON user_address.city_id=city.id JOIN district ON city.district_id=district.id JOIN shipping_cost ON district.id=shipping_cost.district_id WHERE user.email='" . $email . "'");
$user_data = $user_rs->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
    <title>Your Cart - GAP</title>
</head>

<body class="cart">
    <?php include "preloader.php" ?>

    <?php include "navbar.php" ?>
    <div id="blur" class="blur-before">

        <div class="cart__content">

            <?php if ($cart_num > 0) { ?>

                <label class="cart__container-title">your cart</label>

                <div class="cart__container">
                    <div class="cart__c1">

                        <div class="cart__c1-container">

                            <?php
                            for ($y = 0; $y < $cart_num; $y++) {
                                $cart_data = $cart_rs->fetch_assoc();

                            ?>
                                <div class="cart__c1-products_card " id="cart_card_<?php echo $cart_data["stock_id"]; ?>">

                                    <label class="cart__c1-products_card-delete" onclick="deleteCartItem(<?php echo $cart_data["stock_id"]; ?>);"><i class="bi bi-x-lg"></i></label>
                                    <a href="<?php echo 'productView.php?id=' . $cart_data["stock_id"] . '&pid=' . $cart_data["product_id"] . ''; ?>">
                                        <div class="cart__c1-products_card-img">
                                            <img src="<?php echo $cart_data["img1"]; ?>" alt="<?php echo $cart_data["product_name"]; ?>" onclick='productView(id=<?php echo $cart_data["stock_id"]; ?> , pid=<?php echo $cart_data["product_id"]; ?>)' />
                                        </div>
                                    </a>

                                    <div class="cart__c1-products_card-data ">
                                        <a href="<?php echo 'productView.php?id=' . $cart_data["stock_id"] . '&pid=' . $cart_data["product_id"] . ''; ?>">
                                            <p class="cart__c1-products_card-data_title"><?php echo $cart_data["product_name"]; ?></p>
                                        </a>

                                        <!-- <div class="cart__c1-products_card-data_price">
                                    <p>$<?php echo $cart_data["price"] - $cart_data["discount"]; ?></p>
                                    <p class="cart__c1-products_card-data_price-1"><?php if ($cart_data["discount"] > 0) { ?>$<?php echo $cart_data["price"];
                                                                                                                            } ?></p>
                                </div> -->
                                        <div class="cart__c1-products_card-data_size">
                                            <label onclick="showUpdateCartItem(<?php echo $cart_data["stock_id"] . "," . $cart_data["qty_s"] . "," . $cart_data["qty_m"] . "," . $cart_data["qty_l"] . "," . $cart_data["size_s_qty"] . "," . $cart_data["size_m_qty"] . "," . $cart_data["size_l_qty"]; ?>)">
                                                <?php
                                                // if ($cart_data["qty_s"] > 0) {
                                                //     echo "<div><p>s</p> &nbsp- " . $cart_data["qty_s"] . "</div> ";
                                                // }
                                                // if ($cart_data["qty_m"] > 0) {
                                                //     echo "<div><p>m</p> &nbsp;- " . $cart_data["qty_m"] . " </div> ";
                                                // }
                                                // if ($cart_data["qty_l"] > 0) {
                                                //     echo "<div><p>l</p> &nbsp;- " . $cart_data["qty_l"] . " </div> ";
                                                // }
                                                echo "<div><p>s</p> &nbsp- " . $cart_data["qty_s"] . "</div> ";
                                                echo "<div><p>m</p> &nbsp;- " . $cart_data["qty_m"] . " </div> ";
                                                echo "<div><p>l</p> &nbsp;- " . $cart_data["qty_l"] . " </div> ";

                                                ?>

                                            </label>
                                            <div class="cart__c1-products_card-data_size-divider"></div>
                                            <div class="cart__c1-products_card-data_size-subtotal">
                                                <p> $<?php echo ($cart_data["price"] - $cart_data["discount"]) * $full_qty = ($cart_data["qty_s"] + $cart_data["qty_m"] + $cart_data["qty_l"]); ?></p>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="login__form-container_input login__form-container_input-check height-auto" <?php  if($full_qty<1){ ?> onclick="cartItemSelectNone();" <?php } ?>>
                                        <input title="select to buy" id="cart_select_<?php echo $cart_data["stock_id"] ?>" <?php  if($full_qty<1){ ?> style="pointer-events: none;" <?php } ?> onclick="cartItemSelect(<?php
                                                                                                                                                    echo $cart_data["stock_id"];
                                                                                                                                                    ?>);" type="checkbox" <?php if ($cart_data["select"] == "1") {
                                                                                                                                                                                echo "checked";
                                                                                                                                                                            } ?> />

                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>

                    </div>
                    <div class="cart__container-divider"></div>
                    <div class="cart__c2">
                        <div class="cart__c2-container">
                            <div class="cart__c2-container_d1">
                                <label class="cart__c2-container_d1-title">subtotal</label>
                                <label id="cart_subtotal"><?php

                                                            $cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "' AND cart.select='" . "1" . "'");
                                                            $cart_num = $cart_rs->num_rows;

                                                            $subtotal = 0;

                                                            for ($y = 0; $y < $cart_num; $y++) {
                                                                $cart_data = $cart_rs->fetch_assoc();
                                                                $subtotal = $subtotal + ($cart_data["price"] - $cart_data["discount"]) * ($cart_data["qty_s"] + $cart_data["qty_m"] + $cart_data["qty_l"]);
                                                            }
                                                            if ($subtotal > 0) {

                                                                echo "$" . $subtotal;
                                                            } else {
                                                                echo "-";
                                                            }
                                                            ?>
                                </label>
                            </div>
                            <div class="cart__c2-container_d1">
                                <label class="cart__c2-container_d1-title">shipping cost</label>
                                <div>
                                    <label id="shipping_fee"><?php
                                                                if ($user_rs->num_rows > 0) {
                                                                    if ($user_data["shipping_fee"] !== " ") {
                                                                        echo "$" . $shipping_fee = $user_data["shipping_fee"];
                                                                ?>
                                    </label>
                                    <label class="cart__c2-container_d1-address">
                                        <?php
                                                                        echo $user_data["address"] . ",<br>" . $user_data["city_name"] . ",<br>" . $user_data["district_name"] . ",<br>" . $user_data["postal_code"];
                                        ?>
                                    </label>
                                    <p>change your address</p>
                                <?php
                                                                    }
                                                                } else {

                                                                    $cart_rs = Database::search("SELECT * FROM cart INNER JOIN stock ON cart.stock_id=stock.id JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE cart.user_email='" . $email . "' AND cart.select='" . "1" . "'");
                                                                    $cart_num = $cart_rs->num_rows;

                                                                    echo "$" . Database::search("SELECT * FROM shipping_cost ORDER BY shipping_fee ASC")->fetch_assoc()["shipping_fee"];

                                                                    echo " - ";

                                                                    echo "$" . $shipping_fee = Database::search("SELECT * FROM shipping_cost ORDER BY shipping_fee DESC")->fetch_assoc()["shipping_fee"];

                                ?>
                                </label>
                                <p>add your address</p>
                            <?php } ?>
                                </div>
                            </div>
                            <div class="cart__c2-container_d1">
                                <label class="cart__c2-container_d1-title">total</label>
                                <label id="cart_total"><?php

                                                        if ($subtotal > 0) {

                                                            echo "$" . $subtotal + $shipping_fee;
                                                        } else {
                                                            echo "-";
                                                        }

                                                        ?>
                                </label>
                            </div>
                        </div>
                        <div class="cart__c2-button">
                            <button onclick="checkoutProcess(<?php echo $subtotal; ?>);">proceed to checkout</button>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
                <label class="cart__container-title">your cart is empty</label>
            <?php } ?>

        </div>
        <div class="cart__qty-edit" id="cart_edit">
            <div class="cart__qty-edit_container" id="cart_edit_container">
                <div class="cart__qty-edit_container-c1">
                    <div>
                        <div class="productview__container-details_qty-container " id="qty_s_container">
                            <input type="number" id="qty_s" min="1" max="" maxlength="2" value="1" onkeypress='qtycheck(size=1, max=1);' />
                            <label id="qty_s_des" for="qty_s">only 1 left in stock</label>
                        </div>
                        <div class="productview__container-details_qty-container " id="qty_m_container">
                            <input type="number" id="qty_m" min="1" max="..." maxlength="2" value="1" onkeypress='qtycheck(size=2, max=1);' />
                            <label id="qty_m_des" for="qty_m">only 1 left in stock</label>
                        </div>
                        <div class="productview__container-details_qty-container " id="qty_l_container">
                            <input type="number" id="qty_l" min="1" max="..." maxlength="2" value="1" onkeypress='qtycheck(size=3, max=1);' />
                            <label id="qty_l_des" for="qty_l">only 1 left in stock</label>
                        </div>
                    </div>

                    <button id="cart_item_edit_button">ok</button>
                </div>
            </div>
            <div class="cart__qty-edit_screen" id="cart_edit_screen"></div>
        </div>
        <?php include "footer.php" ?>
    </div>

    <script src="script.js"></script>
    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
</body>

</html>