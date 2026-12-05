<?php
session_start();
require "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
    <title>GAP</title>
</head>

<body>
    <?php include "preloader.php" ?>

    <?php include "navbar.php" ?>

    <div id="blur" class="blur-before">

        <div class="index__c1">
            <div class="index__banner">
                <div class="index__banner-txt">
                    <div>
                        <p>"Fashion's tapestry, a vibrant thread,Weaving identities, where desires are spread"</p>
                    </div>
                    <div>
                        <p><a href="#scroll1"><i class="bi bi-chevron-double-down"></i></a></p>
                    </div>
                </div>
                <div class="index__banner-imgs">
                    <img src="resources/images/2ac423e2-5323-11e8-9fed-0242ac110002.webp" alt="cloths" />
                    <img src="resources/images/1.0.women.png" alt="women" />
                    <img src="resources/images/1.0.men.png" alt="men" />
                </div>
            </div>
        </div>

        <div class="index__c2" id="index__c2">
            <div class="scroll1" id="scroll1"></div>
            <div class="index__c2-spacer index__c2-spacer_categories"></div>
            <div class="index__c2-categories">
                <?php

                $category_rs = Database::search("SELECT * FROM`category`");
                $category_num = $category_rs->num_rows;

                for ($y = 0; $y < $category_num; $y++) {
                    $category_data = $category_rs->fetch_assoc();

                ?>
                    <div class="index__c2-categories_card">
                        <p onclick='search(x=2, category=<?php echo $category_data["id"] ?>);'><?php echo $category_data["category_name"]; ?></p>
                    </div>

                <?php
                }
                ?>
            </div>

            <div class="index__c2-products">
                <div class="index__c2-products_title">
                    <p>top selling products</p>
                    <div></div>
                </div>
                <div class="index__c2-products_container">
                    <?php
                    $stock_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE stock.qty>=1 ORDER BY sells DESC LIMIT 4 OFFSET 0");
                    $stock_num = $stock_rs->num_rows;

                    for ($y = 0; $y < $stock_num; $y++) {
                        $stock_data = $stock_rs->fetch_assoc();

                    ?>
                        <div class="index__c2-products_card">
                            <div class="index__c2-products_card-img">
                                <p title="Add to Cart" onclick="<?php if (isset($_SESSION["u"])) { ?>addToCartQuick(<?php echo $stock_data["stock_id"]; ?>);<?php } 
                                else { ?> loginScreen(link='<?php echo $_SERVER['REQUEST_URI']; ?>'); <?php } ?> "><i class="bi bi-bag-plus"></i></p>
                                <a href="<?php echo 'productView.php?id=' . $stock_data["stock_id"] . '&pid=' . $stock_data["product_id"] . ''; ?>">
                                    <img src="<?php echo $stock_data["img1"]; ?>" alt="<?php echo $stock_data["product_name"]; ?>" 
                                    onclick='productView(id=<?php echo $stock_data["stock_id"]; ?> , pid=<?php echo $stock_data["product_id"]; ?>)' />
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
                    ?>
                </div>

                <div class="index__c2-products_title">
                    <p>new stock</p>
                    <div></div>
                </div>
                <div class="index__c2-products_container">
                    <?php
                    $stock_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE stock.qty>=1 ORDER BY date_added DESC LIMIT 4 OFFSET 0");
                    $stock_num = $stock_rs->num_rows;

                    for ($y = 0; $y < $stock_num; $y++) {
                        $stock_data = $stock_rs->fetch_assoc();

                    ?>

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
                    ?>
                </div>

            </div>
        </div>


        <div class="index__c2-spacer"></div>
        <?php include "footer.php" ?>
    </div>
    <script src="script.js"></script>
</body>

</html>