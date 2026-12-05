<?php
session_start();
require "connection.php";

$search_text = "";

$category = "";
$color = "";
$type = "";

$price_max = "1000";
$price_min = "0";

$order_by = "sells";
$order_order = "DESC";

$only_stock = 0;

if (isset($_GET["st"])) {
    $search_text = $_GET["st"];
}
if (isset($_GET["order"])) {
    $order = $_GET["order"];
    if ($order == "1") {
        $order_by = "sells";
        $order_order = "DESC";
    } else if ($order == "2") {
        $order_by = "date_updated";
        $order_order = "DESC";
    } else if ($order == "3") {
        $order_by = "date_updated";
        $order_order = "ASC";
    } else if ($order == "4") {
        $order_by = "price";
        $order_order = "DESC";
    } else if ($order == "5") {
        $order_by = "price";
        $order_order = "ASC";
    } else {
        $order_by = "sells";
        $order_order = "DESC";
    }
}
if (isset($_GET["category"])) {
    $category = $_GET["category"];
}
if (isset($_GET["type"])) {
    $type = $_GET["type"];
}
if (isset($_GET["price-min"]) && $_GET["price-min"] > -1) {
    $price_min = $_GET["price-min"];
}
if (isset($_GET["price-max"]) && $_GET["price-max"] > 1) {
    $price_max = $_GET["price-max"];
}
if (isset($_GET["only_stock"])) {
    if ($_GET["only_stock"] == 1) {
        $only_stock = 1;
    }
}



$rs = Database::search("SELECT * FROM `color`");
$n = $rs->num_rows;
$color_get_set = 0;
for ($x = 0; $x < $n; $x++) {
    $d = $rs->fetch_assoc();
    $color_id = 'color_' . $d["id"] . '';
    if (isset($_GET[$color_id])) {
        $color_get_set = 1;
    }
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
    <title> <?php
            if (isset($_GET["st"])) {
                if (!$search_text == "") {
                    echo "Search results for '" . $search_text . "' |";
                }
            } ?> GAP </title>
</head>

<body class="search">
    <?php include "navbar.php" ?>
    <?php include "preloader.php" ?>
    <div class="blur-before" id="blur">
        <form class="search__container" method="get">
            <div class="search__container-input" id="search__container-input">
                <input id="search__container-input_input" name="st" type="text" placeholder="search" value="<?php echo $search_text; ?>" />
                <button type="submit"><i class="bi bi-search"></i></button>
                <label onclick="advancedSearch();"><i class="bi bi-binoculars-fill"></i></label>
            </div>
            <div class="search__container-input_select" id="search__container-input_select">
                <div class="productview__container-imgs_preview-close" onclick="closeAdvancedSearch();"></div>
                <i class="bi bi-x productview__container-imgs_preview-closebtn" onclick="closeAdvancedSearch();"></i>
                <div class="search__container-input_select-container">
                    <div class="search__container-input_select-order search__container-input_select-border">
                        <select name="order">
                            <option value="">select order</option>
                            <option value="1" <?php if (isset($_GET["order"])) {
                                                    if ($_GET["order"] == 1) {
                                                        echo "selected";
                                                    }
                                                } ?>>most popular</option>
                            <option value="2" <?php if (isset($_GET["order"])) {
                                                    if ($_GET["order"] == 2) {
                                                        echo "selected";
                                                    }
                                                } ?>>newest</option>
                            <option value="3" <?php if (isset($_GET["order"])) {
                                                    if ($_GET["order"] == 3) {
                                                        echo "selected";
                                                    }
                                                } ?>>oldest</option>
                            <option value="4" <?php if (isset($_GET["order"])) {
                                                    if ($_GET["order"] == 4) {
                                                        echo "selected";
                                                    }
                                                } ?>>price: highest first</option>
                            <option value="5" <?php if (isset($_GET["order"])) {
                                                    if ($_GET["order"] == 5) {
                                                        echo "selected";
                                                    }
                                                } ?>>price: lowest first</option>
                        </select>
                    </div>
                    <div class="search__container-input_select-category search__container-input_select-border">
                        <!-- <label for="category">category</label> -->
                        <select name="category" id="category">
                            <option value="">Select category</option>
                            <?php

                            $rs = Database::search("SELECT * FROM `category`");
                            $n = $rs->num_rows;

                            for ($x = 0; $x < $n; $x++) {
                                $d = $rs->fetch_assoc();

                            ?>

                                <option value="<?php echo $d["id"]; ?>" <?php if (isset($_GET["category"])) {
                                                                            if ($_GET["category"] == $d["id"]) {
                                                                                echo "selected";
                                                                            }
                                                                        } ?>><?php echo $d["category_name"]; ?></option>

                            <?php

                            }

                            ?>
                        </select>
                    </div>
                    <div class="search__container-input_select-type search__container-input_select-border">
                        <!-- <label for="type">type</label> -->
                        <select name="type" id="type">
                            <option value="">Select type</option>
                            <?php

                            $rs = Database::search("SELECT * FROM `type`");
                            $n = $rs->num_rows;

                            for ($x = 0; $x < $n; $x++) {
                                $d = $rs->fetch_assoc();

                            ?>

                                <option value="<?php echo $d["id"]; ?>" <?php if (isset($_GET["type"])) {
                                                                            if ($_GET["type"] == $d["id"]) {
                                                                                echo "selected";
                                                                            }
                                                                        } ?>><?php echo $d["type_name"]; ?></option>

                            <?php

                            }

                            ?>
                        </select>
                    </div>
                    <div class="search__container-input_select-price search__container-input_select-border">
                        <p>set price</p>
                        <div>
                            <p>$</p>
                            <input type="number" id="price-min" placeholder="min" name="price-min" value="<?php if (isset($_GET["price-min"])) {
                                                                                                                echo $_GET["price-min"];
                                                                                                            } ?>" />
                            <p>-</p>
                            <input type="number" id="price-max" placeholder="max" name="price-max" value="<?php if (isset($_GET["price-max"])) {
                                                                                                                echo $_GET["price-max"];
                                                                                                            } ?>" />
                        </div>
                    </div>
                    <div class="search__container-input_select-color ">
                        <p>select colors</p>
                        <div class="productview__container-details_color-selector">

                            <?php
                            $rs = Database::search("SELECT * FROM `color`");
                            $n = $rs->num_rows;

                            for ($x = 0; $x < $n; $x++) {
                                $d = $rs->fetch_assoc();
                            ?>
                                <div id="color_container_<?php echo $d["id"]; ?>" class="productview__container-details_color-selector_container <?php $color_id = 'color_' . $d["id"] . '';
                                                                                                                                                    if (isset($_GET[$color_id])) {
                                                                                                                                                        echo "productview__container-details_color-selector_container-selected";
                                                                                                                                                    }  ?>">
                                    <input type="checkbox" id="color_<?php echo $d["id"]; ?>" value="1" name="color_<?php echo $d["id"]; ?>" <?php if (isset($_GET[$color_id])) {
                                                                                                                                                    echo "checked";
                                                                                                                                                } ?> />
                                    <div class="productview__container-details_color-selector_container-color" style="background-color: #<?php echo $d["color_code"]; ?>;"></div>
                                    <label class="productview__container-details_color-selector_container-circle" for="color_<?php echo $d["id"]; ?>" onclick='searchSelectColor(cid="color_container_<?php echo $d["id"]; ?>");'></label>
                                </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                    <div class="search__container-input_select-stock">
                        <div>
                            <div class="login__form-container_input login__form-container_input-check height-auto ">
                                <input id="only_stock" name="only_stock" value="1" type="checkbox" <?php if (isset($_GET["only_stock"])) {
                                                                                                        echo "checked";
                                                                                                    } ?> />
                                <label for="only_stock">only show available items</label>
                            </div>
                        </div>
                        <button class="search__container-input_select-btn" type="submit">apply</button>
                    </div>
                </div>
            </div>

        </form>

        <div class="index__c2" id="index__c2">
            <div class="index__c2-products_title">
                <p><?php if (empty($search_text)) {
                        echo "filterd results";
                    } else { ?>you searched for: <?php echo $search_text;
                                                } ?></p>
            </div>
            <div class="index__c2-products">
                <div class="index__c2-products_container">
                    <?php
                    $stock_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id 
                    JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id 
                    WHERE qty>=1 AND category_id LIKE '%" . $category . "%' AND type_id LIKE '%" . $type 
                    . "%' AND color_id LIKE '%" . $color . "%'  AND (product_name LIKE '%" . $search_text . "%' OR description LIKE '%" . $search_text . "%')
                    ORDER BY " . $order_by . " " . $order_order . "");
                    $stock_num = $stock_rs->num_rows;

                    for ($y = 0; $y < $stock_num; $y++) {
                        $stock_data = $stock_rs->fetch_assoc();

                        if ($price_min <= ($stock_data["price"] - $stock_data["discount"]) && ($stock_data["price"] - $stock_data["discount"]) <= $price_max) {

                            $rs = Database::search("SELECT * FROM `color`");
                            $n = $rs->num_rows;

                            $show_card = 0;

                            for ($x = 0; $x < $n; $x++) {
                                $d = $rs->fetch_assoc();
                                $color_id = 'color_' . $d["id"] . '';
                                if (isset($_GET[$color_id])) {
                                    if ($d["id"] == $stock_data["color_id"]) {
                                        $show_card = 1;
                                    }
                                }
                            }
                            if ($show_card == 1 or $color_get_set == 0) {

                    ?>
                                <!-- <a href="<?php echo 'productView.php?id=' . $stock_data["stock_id"] . '&pid=' . $stock_data["product_id"] . ''; ?>"> -->
                                <div class="index__c2-products_card">
                                    <div class="index__c2-products_card-img">
                                        <p title="Add to Cart" onclick="<?php if (isset($_SESSION["u"])) { ?>addToCartQuick(<?php echo $stock_data["stock_id"]; ?>);<?php } else { ?> loginScreen(link='<?php echo $_SERVER['REQUEST_URI']; ?>'); <?php } ?> "><i class="bi bi-bag-plus"></i></p>
                                        <a href="<?php echo 'productView.php?id=' . $stock_data["stock_id"] . '&pid=' . $stock_data["product_id"] . ''; ?>">
                                            <img src="<?php echo $stock_data["img1"]; ?>" alt="<?php echo $stock_data["product_name"]; ?>" onclick='productView(id=<?php echo $stock_data["stock_id"]; ?> , pid=<?php echo $stock_data["product_id"]; ?>)' />
                                        </a>
                                    </div>
                                    <a href="<?php echo 'productView.php?id=' . $stock_data["stock_id"] . '&pid=' . $stock_data["product_id"] . ''; ?>">
                                        <p class="index__c2-products_card-title"><?php echo $stock_data["product_name"]; ?></p>
                                        <div class="index__c2-products_card-price">
                                            <p>$<?php echo $stock_data["price"] - $stock_data["discount"]; ?></p>
                                            <p class="index__c2-products_card-price_1"><?php if ($stock_data["discount"] > 0) { ?>$<?php echo $stock_data["price"];
                                                                                                                                } ?></p>
                                        </div>
                                    </a>
                                </div>


                            <?php
                            }
                            $show_card = 0;
                        }
                    }


                    $stock1_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id 
                WHERE qty<1 AND category_id LIKE '%" . $category . "%' AND type_id LIKE '%" . $type . "%' AND color_id LIKE '%" . $color . "%'  AND (product_name LIKE '%" . $search_text . "%' OR description LIKE '%" . $search_text . "%')
                ORDER BY " . $order_by . " " . $order_order . "");
                    $stock1_num = $stock1_rs->num_rows;

                    for ($y = 0; $y < $stock1_num; $y++) {
                        $stock1_data = $stock1_rs->fetch_assoc();

                        if ($price_min <= ($stock1_data["price"] - $stock1_data["discount"]) && ($stock1_data["price"] - $stock1_data["discount"]) <= $price_max) {
                            $rs = Database::search("SELECT * FROM `color`");
                            $n = $rs->num_rows;

                            $show_card = 0;

                            for ($x = 0; $x < $n; $x++) {
                                $d = $rs->fetch_assoc();
                                $color_id = 'color_' . $d["id"] . '';
                                if (isset($_GET[$color_id])) {
                                    if ($d["id"] == $stock1_data["color_id"]) {
                                        $show_card = 1;
                                    }
                                }
                            }
                            if (!$only_stock == 1 && ($show_card == 1 or $color_get_set == 0)) {

                            ?>

                                <a href="<?php echo 'productView.php?id=' . $stock1_data["stock_id"] . '&pid=' . $stock1_data["product_id"] . ''; ?>">
                                    <div class="index__c2-products_card">
                                        <div class="index__c2-products_card-img">
                                            <img src="<?php echo $stock1_data["img1"]; ?>" alt="<?php echo $stock1_data["product_name"]; ?>" onclick='productView(id=<?php echo $stock1_data["stock_id"]; ?> , pid=<?php echo $stock1_data["product_id"]; ?>)' />
                                            <div class="index__c2-products_card-img_outofstock"><label>out of stock</label></div>
                                        </div>
                                        <p class="index__c2-products_card-title"><?php echo $stock1_data["product_name"]; ?></p>
                                        <div class="index__c2-products_card-price">
                                            <p>$<?php echo $stock1_data["price"] - $stock1_data["discount"]; ?></p>
                                            <p class="index__c2-products_card-price_1"><?php if ($stock1_data["discount"] > 0) { ?>$<?php echo $stock1_data["price"];
                                                                                                                                } ?></p>
                                        </div>
                                    </div>
                                </a>

                    <?php
                            }
                            $show_card = 0;
                        }
                    }
                    ?>
                </div>
                <p class="search__no-result" style="display:<?php if ($stock1_num < 1 && $stock_num < 1) {
                                                                echo "block";
                                                            } ?> ;">no result found</p>
            </div>
        </div>

        <a class="search__scroll" id="search__scroll" href="#"><i class="bi bi-search"></i></a>


        <div class="index__c2-spacer"></div>

        <?php include "footer.php" ?>

    </div>


    <script src="script.js"></script>
</body>

</html>