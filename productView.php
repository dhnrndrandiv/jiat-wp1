<?php
session_start();
require "connection.php";

if (isset($_GET["pid"])) {
    $stock_id = $_GET["id"];
    $product_id = $_GET["pid"];

    $stock_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id 
    JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE stock.id='" . $stock_id . "'");
    $stock_num = $stock_rs->num_rows;
    $stock_data = $stock_rs->fetch_assoc();

    $stock1_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id 
    JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE stock.product_id='" . $product_id  . "'");
    $stock1_num = $stock1_rs->num_rows;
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
    <title><?php echo ucwords($stock_data["product_name"]); ?> - GAP</title>
</head>

<body>
    <?php include "preloader.php" ?>

    <?php include "navbar.php" ?>
    <!-- <label class="load_previous" onclick="loadPrevious();"><i class="bi bi-caret-left-fill"></i>back</label> -->
    <div class="productview__container-imgs_preview" id="productview__container-imgs_preview">
        <div class="productview__container-imgs_preview-close" onclick="closePreviewImage();"></div>
        <i class="bi bi-x productview__container-imgs_preview-closebtn" onclick="closePreviewImage();"></i>
        <p class="productview__container-imgs_preview-sidebtn" onclick="previousPreviewImage();"><i class="bi bi-caret-left"></i></p>
        <img id="product_img_preview" src="<?php echo $stock_data["img1"] ?>" />
        <p class="productview__container-imgs_preview-sidebtn" onclick="nextPreviewImage();"><i class="bi bi-caret-right"></i></p>
        <div class="productview__container-imgs_preview-bottombtn">
            <p onclick="previousPreviewImage();"><i class="bi bi-caret-left"></i></p>
            <p onclick="nextPreviewImage();"><i class="bi bi-caret-right"></i></p>
        </div>
    </div>
    <div id="blur" class="blur-before">
        <div class="productview__container" id="productview__container">
            <div class="productview__container-imgs">
                <img id="product_img_main" src="<?php echo $stock_data["img1"] ?>" onclick="previewImage();" />
                <div class="productview__container-imgs_selector">
                    <img id="product_img1" class="img-inactive" src="<?php echo $stock_data["img1"] ?>" onclick='productViewImgChange( img=1);' />
                    <img id="product_img2" alt="<?php echo $stock_data["img2"] ?>" src="<?php echo $stock_data["img2"] ?>" style="<?php if ($stock_data["img2"] == 0 or empty($stock_data["img2"])) {
                                                                                                                                        echo "display:none";
                                                                                                                                    } ?>;" onclick='productViewImgChange( img=2);' />
                    <img id="product_img3" alt="<?php echo $stock_data["img3"] ?>" src="<?php echo $stock_data["img3"] ?>" style="<?php if ($stock_data["img3"] == 0 or empty($stock_data["img3"])) {
                                                                                                                                        echo "display:none";
                                                                                                                                    } ?>;" onclick='productViewImgChange( img=3);' />
                    <img id="product_img4" alt="<?php echo $stock_data["img4"] ?>" src="<?php echo $stock_data["img4"] ?>" style="<?php if ($stock_data["img4"] == 0 or empty($stock_data["img4"])) {
                                                                                                                                        echo "display:none";
                                                                                                                                    } ?>;" onclick='productViewImgChange( img=4);' />
                </div>
            </div>

            <div class="productview__container-details">
                <p class="productview__container-detials_name"><?php echo $stock_data["product_name"]; ?></p>
                <p class="productview__container-detials_color-name"><?php echo $stock_data["color_name"]; ?></p>
                <div class="productview__container-details_price">
                    <p>$<?php echo $stock_data["price"] - $stock_data["discount"]; ?></p>
                    <p class="productview__container-details_price-1"><?php if ($stock_data["discount"] > 0) { ?>$<?php echo $stock_data["price"];
                                                                                                                } ?></p>
                </div>
                <div class="productview__container-details_line"></div>
                <div class="productview__container-details_color">
                    <p>color</p>
                    <div class="productview__container-details_color-selector">
                        <?php for ($y = 0; $y < $stock1_num; $y++) {
                            $stock1_data = $stock1_rs->fetch_assoc();
                        ?>
                            <div class="productview__container-details_color-selector_container <?php if ($stock1_data["color_code"] == $stock_data["color_code"]) {
                                                                                                    echo "productview__container-details_color-selector_container-disabled";
                                                                                                } ?>">
                                <div class="productview__container-details_color-selector_container-color" style="background-color: #<?php echo $stock1_data["color_code"]; ?>;"></div>
                                <div class="productview__container-details_color-selector_container-circle" onclick='productView(id=<?php echo $stock1_data["stock_id"]; ?> , pid=<?php echo $stock_data["product_id"]; ?>)'></div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <?php if ($stock_data["qty"] > 0) { ?>
                    <div class="productview__container-details_size">
                        <p>size</p>
                        <div class="productview__container-details_size-selector">
                            <label class="productview__container-details_size-selector_label <?php if (!$stock_data["size_s_qty"] > 0) {
                                                                                                    echo "productview__container-details_size-selector_label-disable";
                                                                                                } ?>" onclick='productViewSize(size="s");' id="sizeb_s">s</label>
                            <label class="productview__container-details_size-selector_label <?php if (!$stock_data["size_m_qty"] > 0) {
                                                                                                    echo "productview__container-details_size-selector_label-disable";
                                                                                                } ?>" onclick='productViewSize(size="m");' id="sizeb_m">m</label>
                            <label class="productview__container-details_size-selector_label <?php if (!$stock_data["size_l_qty"] > 0) {
                                                                                                    echo "productview__container-details_size-selector_label-disable";
                                                                                                } ?>" onclick='productViewSize(size="l");' id="sizeb_l">l</label>
                            <input type="checkbox" id="size_s" />
                            <input type="checkbox" id="size_m" />
                            <input type="checkbox" id="size_l" />
                        </div>
                    </div>
                    <div class="productview__container-details_qty" id="productview__container-details_qty">
                        <p>qty</p>
                        <div class="productview__container-details_qty-container " id="qty_s_container">
                            <?php $size_s = $stock_data["size_s_qty"]; ?>
                            <!-- <button><i class="bi bi-dash"></i></button> -->
                            <input type="number" id="qty_s" min="1" max="<?php echo $size_s; ?>" maxlength="2" value="1" onkeypress='qtycheck(size=1, max=<?php echo $size_s; ?>);' />
                            <!-- <button><i class="bi bi-plus"></i></button> -->
                            <label for="qty_s">only <?php echo $size_s; ?> left in stock</label>
                        </div>
                        <div class="productview__container-details_qty-container " id="qty_m_container">
                            <?php $size_m = $stock_data["size_m_qty"]; ?>
                            <input type="number" id="qty_m" min="1" max="<?php echo $size_m; ?>" maxlength="2" value="1" onkeypress='qtycheck(size=2, max=<?php echo $size_m; ?>);' />
                            <label for="qty_m">only <?php echo $size_m; ?> left in stock</label>
                        </div>
                        <div class="productview__container-details_qty-container " id="qty_l_container">
                            <?php $size_l = $stock_data["size_l_qty"]; ?>
                            <input type="number" id="qty_l" min="1" max="<?php echo $size_l; ?>" maxlength="2" value="1" onkeypress='qtycheck(size=3, max=<?php echo $size_l; ?>);' />
                            <label for="qty_l">only <?php echo $size_l; ?> left in stock</label>
                        </div>
                    </div>
                    <div class="productview__container-details_buttons" id="productview__container-details_buttons">
                        <button onclick="<?php if (isset($_SESSION["u"])) { ?>addToCart(<?php echo $stock_id . "," .  $product_id; ?>);<?php } else { ?> loginScreen(link='<?php echo $_SERVER['REQUEST_URI']; ?>'); <?php } ?> ">add to cart</button>
                        <label onclick="cart();">checkout</label>
                    </div>
                <?php } else { ?>
                    <div class="productview__container-details_outofstock">
                        <p>out of stock</p>
                    </div>
                <?php } ?>
                <div class="productview__container-details_spacer"></div>
                <div class="productview__container-details_line"></div>
                <div class="productview__container-details_description">
                    <p>description</p>
                    <p class="productview__container-details_description-p"><?php echo $stock_data["description"]; ?></p>
                </div>
            </div>
        </div>
        <div class="index__c2-products productview__products">
            <div class="index__c2-products_title">
                <p>recommended products</p>
                <div></div>
            </div>
            <div class="index__c2-products_container">
                <?php
                $cat_id = $stock_data["category_id"];
                $stock_rs = Database::search("SELECT * FROM stock INNER JOIN product ON stock.product_id=product.id JOIN color ON stock.color_id=color.id JOIN stock_img ON stock.id=stock_img.stock_id WHERE NOT stock.product_id='" . $product_id . "' AND stock.qty>=1 AND product.category_id='" . $cat_id . "' ORDER BY sells DESC LIMIT 4 OFFSET 0");
                $stock_num = $stock_rs->num_rows;

                for ($y = 0; $y < $stock_num; $y++) {
                    $stock_data = $stock_rs->fetch_assoc();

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
                    <!-- </a> -->

                <?php
                }
                ?>
            </div>
        </div>
        <?php include "footer.php" ?>
    </div>

    <script src="script.js"></script>
</body>

</html>