<?php

session_start();

require "connection.php";

$product_new = $_POST["product_new"];
$stock_product_id = $_POST["stock_product_id"];
$product_name = $_POST["product_name"];

$type_new = $_POST["type_new"];
$product_type_id = $_POST["product_type_id"];
$type_name = $_POST["type_name"];

$category_new = $_POST["category_new"];
$product_category_id = $_POST["product_category_id"];
$category_name = $_POST["category_name"];

$product_description = $_POST["product_description"];

$color_new = $_POST["color_new"];
$stock_color_id = $_POST["stock_color_id"];
$color_name = $_POST["color_name"];
$color_code = $_POST["color_code"];

$stock_qty = $_POST["stock_qty"];
$stock_price = $_POST["stock_price"];
$stock_discount = $_POST["stock_discount"];

$d = new DateTime();
$tz = new DateTimeZone("Asia/Colombo");
$d->setTimezone($tz);
$date = $d->format('Y/m/d h:i:s');

$rload="0";

$allowed_image_extentions = array("jpg", "jpeg", "png", "avif", "svg+xml");

if((!empty($stock_product_id) or !empty($product_name)) and (!empty($stock_color_id) or !empty($color_name)) 
and !empty($stock_qty) and !empty($stock_price) and isset($_FILES["stock_image1"])){

if ($product_new == "true") {
    if ($type_new == "true"){
        if(!empty($type_name)){
            Database::iud("INSERT INTO `type` (`type_name`) VALUES ('" . $type_name . "') ");
            $product_type_id = Database::search("SELECT * FROM `type` WHERE `type_name` = '" . $type_name . "' ")->fetch_assoc()['id'];

            $rload="1";

        }else{
            if ($rload=="0"){
                echo "please add a product type name \n";
            }
        }
    }
    if ($category_new == "true") {
            if(isset($_FILES["category_image"]) and !empty($category_name)){
                $category_image = $_FILES["category_image"];

                $extension = pathinfo($category_image["name"],PATHINFO_EXTENSION);

                if (in_array($extension,$allowed_image_extentions)){
                    $category_image_name = "resources/category_images/" .$category_name .uniqid(). "." .$extension;
                    move_uploaded_file($category_image["tmp_name"], $category_image_name);

                    Database::iud("INSERT INTO `category` (`category_name`,`img_src`) VALUES ('" . $category_name . "','".$category_image_name."') ");
                    $product_category_id = Database::search("SELECT * FROM `category` WHERE `category_name` = '" . $category_name . "' ")->fetch_assoc()['id'];

                    $rload="1";
        

                }else{
                    if ($rload=="0"){
                        echo "file type is not allowed \n";
                    }
                }
            }else{
                if ($rload=="0"){
                    echo "please add category name and category image \n";
                }
            }
    }
    if(!empty($product_name) and !empty($product_type_id) and !empty($product_category_id)){
        Database::iud("INSERT INTO `product` (`product_name`,`type_id`,`category_id`,`description`) 
        VALUES ('" . $product_name . "','" . $product_type_id . "','" . $product_category_id . "','" . $product_description . "')");
        $stock_product_id = Database::search("SELECT * FROM `product` WHERE `product_name` = '" . $product_name . "' ")->fetch_assoc()["id"];

        $rload="1";

    }else{
        if ($rload=="0"){
            echo "please add the product name and select the product type and category \n";
        }
    }
}
    
if ($color_new == "true") {
    if(!empty($color_name) and !empty($color_code)){
        Database::iud("INSERT INTO `color` (`color_name`,`color_code`) VALUES ('" . $color_name . "','".$color_code."') ");
        $stock_color_id = Database::search("SELECT * FROM `color` WHERE `color_name` = '" . $color_name . "' ")->fetch_assoc()['id'];

        $rload="1";

    }else{
        if ($rload=="0"){
            echo "please add name and color code \n";
        }
    }
}


    if(empty($stock_discount)){
        $stock_discount="0";
    }

    if(isset($_FILES["stock_image1"])){
        $stock_image1 = $_FILES["stock_image1"];

        $extension = pathinfo($stock_image1["name"],PATHINFO_EXTENSION);

        if (in_array($extension,$allowed_image_extentions)){
            $stock_image1_name = "resources/stock_images/" .$stock_product_id .$stock_color_id ."1" .uniqid(). "." .$extension;
            move_uploaded_file($stock_image1["tmp_name"], $stock_image1_name);
        }
    }
    if(isset($_FILES["stock_image2"])){
        $stock_image2 = $_FILES["stock_image2"];

        $extension = pathinfo($stock_image2["name"],PATHINFO_EXTENSION);

        if (in_array($extension,$allowed_image_extentions)){
            $stock_image2_name = "resources/stock_images/" .$stock_product_id .$stock_color_id ."2" .uniqid(). "." .$extension;
            move_uploaded_file($stock_image2["tmp_name"], $stock_image2_name);
        }
    }else{
        $stock_image2_name="0";
    }
    if(isset($_FILES["stock_image3"])){
        $stock_image3 = $_FILES["stock_image3"];

        $extension = pathinfo($stock_image3["name"],PATHINFO_EXTENSION);

        if (in_array($extension,$allowed_image_extentions)){
            $stock_image3_name = "resources/stock_images/" .$stock_product_id .$stock_color_id ."3" .uniqid(). "." .$extension;
            move_uploaded_file($stock_image3["tmp_name"], $stock_image3_name);
        }
    }else{
        $stock_image3_name="0";
    }
    if(isset($_FILES["stock_image4"])){
        $stock_image4 = $_FILES["stock_image4"];

        $extension = pathinfo($stock_image4["name"],PATHINFO_EXTENSION);

        if (in_array($extension,$allowed_image_extentions)){
            $stock_image4_name = "resources/stock_images/" .$stock_product_id .$stock_color_id ."4" .uniqid(). "." .$extension;
            move_uploaded_file($stock_image4["tmp_name"], $stock_image4_name);
        }
    }else{
        $stock_image4_name="0";
    }

    Database::iud("INSERT INTO `stock` (`product_id` , `color_id`, `qty`, `price`, `discount`,`date_added`,`date_updated`) 
    VALUES ('" . $stock_product_id . "','" . $stock_color_id . "','" . $stock_qty . "','" . $stock_price . "','" . $stock_discount . "','" . $date . "','" . $date . "');");
    $stock_id = Database::search("SELECT * FROM `stock` WHERE `product_id` = '" . $stock_product_id . "' AND `color_id`='".$stock_color_id."' ")->fetch_assoc()['id'];

    Database::iud("INSERT INTO `stock_img` (`stock_id` , `img1`, `img2`, `img3`, `img4`) 
    VALUES ('" . $stock_id . "','" . $stock_image1_name . "','" . $stock_image2_name . "','" . $stock_image3_name . "','" . $stock_image4_name . "');");

    $rload="0";
    
    echo("success");
}else{
    if ($rload=="0"){
        echo "please select the product, color and add the quantity, price and atleast the first image \n";
    }
}

if ($rload=="1"){
    echo "please reload";
}