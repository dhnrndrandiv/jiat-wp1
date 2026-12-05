<?php
session_start();
require "connection.php";

if (isset($_GET["order_id"]) and isset($_SESSION["u"])) {
    $order_id = $_GET["order_id"];
    $email = $_SESSION["u"]["email"];

    $order_rs = Database::search("SELECT * FROM `order` WHERE `id`='" . $order_id . "' AND `user_email`='" . $email . "'");
    $order_num = $order_rs->num_rows;
    $order_data = $order_rs->fetch_assoc();

    if ($order_num < 1) {
        header("Location: index.php");
    }

    $invoice_rs = Database::search("SELECT * FROM `invoice` INNER JOIN stock ON invoice.stock_id=stock.id 
    JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id 
    WHERE order_id='" . $order_id  . "'");
    $invoice_num = $invoice_rs->num_rows;
} else {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
    <title>Order #<?php echo $order_id; ?> - GAP</title>
</head>

<body class="invoice">

    <?php include "preloader.php" ?>

    <?php include "navbar.php" ?>
    <div id="blur" class="blur-before">

        <div class="invoice__content">
                <div class="invoice__title">
                    <label>Invoice</label>
                    <p>Order #<?php echo $order_id; ?></p>
                </div>
            <div class="cart__container">
                <div class="cart__c1">

                    <div class="cart__c1-container">

                        <?php
                        for ($y = 0; $y < $invoice_num; $y++) {
                            $invoice_data = $invoice_rs->fetch_assoc();

                        ?>
                            <div class="cart__c1-products_card " id="cart_card_<?php echo $invoice_data["stock_id"]; ?>">

                                <a href="<?php echo 'productView.php?id=' . $invoice_data["stock_id"] . '&pid=' . $invoice_data["product_id"] . ''; ?>">
                                    <div class="cart__c1-products_card-img">
                                        <img src="<?php echo $invoice_data["img1"]; ?>" alt="<?php echo $invoice_data["product_name"]; ?>" onclick='productView(id=<?php echo $invoice_data["stock_id"]; ?> , pid=<?php echo $invoice_data["product_id"]; ?>)' />
                                    </div>
                                </a>

                                <div class="cart__c1-products_card-data ">
                                    <a href="<?php echo 'productView.php?id=' . $invoice_data["stock_id"] . '&pid=' . $invoice_data["product_id"] . ''; ?>">
                                        <p class="cart__c1-products_card-data_title"><?php echo $invoice_data["product_name"]; ?></p>
                                    </a>

                                    <div class="cart__c1-products_card-data_size">
                                        <label>
                                            <?php
                                            echo "<div><p>s</p> &nbsp- " . $invoice_data["qty_s"] . "</div> ";
                                            echo "<div><p>m</p> &nbsp;- " . $invoice_data["qty_m"] . " </div> ";
                                            echo "<div><p>l</p> &nbsp;- " . $invoice_data["qty_l"] . " </div> ";
                                            ?>

                                        </label>
                                        <!-- <div class="cart__c1-products_card-data_size-divider"></div> -->
                                        <div class="cart__c1-products_card-data_size-subtotal">
                                            <p> $<?php echo $invoice_data["subtotal"]; ?></p>
                                        </div>

                                    </div>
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
                            <label id="cart_subtotal">$<?php echo $order_data["total"] - $order_data["shipping_cost"]; ?></label>
                        </div>
                        <div class="cart__c2-container_d1">
                            <label class="cart__c2-container_d1-title">shipping cost</label>
                            <div>
                                <label id="shipping_fee">$<?php echo $order_data["shipping_cost"] ?></label>
                                <label class="cart__c2-container_d1-address"><?php echo $order_data["address"] ?></label>
                            </div>
                        </div>
                        <div class="cart__c2-container_d1">
                            <label class="cart__c2-container_d1-title">total</label>
                            <label id="cart_total">$<?php echo $order_data["total"]; ?>
                            </label>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <?php include "footer.php" ?>


        <script src="script.js"></script>
</body>

</html>