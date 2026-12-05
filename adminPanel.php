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

    <title>Admin Panel</title>
</head>

<body>

    <div class="adminpanel__c1">
        <!-- get user info -->
        <!-- edit user info -->
        <!-- add products -->
        <div class="adminpanel__c1-stock">
            <div class="adminpanel__c1-stock_add">
                <!-- Product -->

                <input type="checkbox" class="product_new" id="product_new" style="display: none;" />
                <div class="adminpanel__input adminpanel__c1-product_select">
                    <label for="stock_product_id">Product</label>
                    <select class="adminpanel__input-select" id="stock_product_id">

                        <option class="select_value0" value="0">Select Product</option>

                        <?php
                        $product_rs = Database::search("SELECT * FROM`product`");
                        $product_num = $product_rs->num_rows;

                        for ($y = 0; $y < $product_num; $y++) {
                            $product_data = $product_rs->fetch_assoc();

                        ?>

                            <option value="<?php echo $product_data["id"]; ?>"><?php echo $product_data["product_name"]; ?></option>

                        <?php
                        }
                        ?>

                    </select>
                    <div><label for="product_new" class="adminpanel__c1-stock_new">Add a new product</label></div>
                </div>


                <div class="adminpanel__c1-product_add">
                    <div class="adminpanel__input">
                        <div><label for="product_new" class="adminpanel__c1-stock_new">Select a already added product</label></div>
                        <label>Product Name</label>
                        <input type="text" id="product_name" placeholder="Product Name" />
                    </div>
                    <!-- Type -->
                    <input type="checkbox" class="type_new" id="type_new" style="display: none;" />
                    <div class="adminpanel__input adminpanel__c1-type_select">
                        <label for="product_type_id">Product Type</label>
                        <select name="" id="product_type_id">

                            <option class="select_value0" value="0">Select Type</option>

                            <?php
                            $type_rs = Database::search("SELECT * FROM`type`");
                            $type_num = $type_rs->num_rows;
                            ?>
                            
                            <?php
                            for ($y = 0; $y < $type_num; $y++) {
                                $type_data = $type_rs->fetch_assoc();
                            ?>
                                <option value="<?php echo $type_data["id"]; ?>"><?php echo $type_data["type_name"]; ?></option>
                            <?php
                            }
                            ?>

                        </select>
                        <div><label for="type_new" class="adminpanel__c1-stock_new">Add a new product type</label></div>
                    </div>


                    <div class="adminpanel__c1-type_add">
                        <div class="adminpanel__input">
                            <div><label for="type_new" class="adminpanel__c1-stock_new">Select a already added product type</label></div>
                            <label for="type_nme">Type Name</label>
                            <input type="text" id="type_name" placeholder="Type Name" />
                        </div>
                    </div>
                    <!-- /type -->

                    <!-- Category -->
                    <input type="checkbox" class="category_new" id="category_new" style="display: none;" />
                    <div class="adminpanel__input adminpanel__c1-category_select">
                        <label for="product_category_id">Product Category</label>
                        <select name="" id="product_category_id">

                            <option class="select_value0" value="0">Select Category</option>

                            <?php
                            $category_rs = Database::search("SELECT * FROM`category`");
                            $category_num = $category_rs->num_rows;
                            ?>
                            <?php
                            for ($y = 0; $y < $category_num; $y++) {
                                $category_data = $category_rs->fetch_assoc();
                            ?>
                                <option value="<?php echo $category_data["id"]; ?>"><?php echo $category_data["category_name"]; ?></option>
                            <?php
                            }
                            ?>

                        </select>
                        <div><label for="category_new" class="adminpanel__c1-stock_new">Add a new product category</label></div>
                    </div>


                    <div class="adminpanel__c1-category_add">
                        <div class="adminpanel__input">
                            <div><label for="category_new" class="adminpanel__c1-stock_new">Select a already added product category</label></div>
                            <label>Category Name</label>
                            <input type="text" id="category_name" placeholder="Category Name" />
                        </div>
                        <div class="adminpanel__input">
                            <label>Category Image</label>
                            <div class="adminpanel__input-images">
                                <input type="file" id="category_image" accept="image/*" />
                            </div>
                        </div>
                    </div>
                    <!-- /category -->

                    <div class="adminpanel__input">
                        <label>Product Description</label>
                        <textarea type="text" id="product_description" placeholder="Write the description here"></textarea>
                    </div>
                </div>
                <!-- /product -->
                <!-- Color -->
                <input type="checkbox" class="color_new" id="color_new" style="display: none;" />
                <div class="adminpanel__input adminpanel__c1-color_select">
                    <label for="stock_color_id">Color</label>
                    <select name="" id="stock_color_id">

                        <option class="select_value0" value="0">Select Color</option>

                        <?php
                        $color_rs = Database::search("SELECT * FROM`color`");
                        $color_num = $color_rs->num_rows;

                        for ($y = 0; $y < $color_num; $y++) {
                            $color_data = $color_rs->fetch_assoc();

                        ?>

                            <option value="<?php echo $color_data["id"]; ?>"><?php echo $color_data["color_name"]; ?></option>

                        <?php
                        }
                        ?>

                    </select>
                    <div><label for="color_new" class="adminpanel__c1-stock_new">Add a new color</label></div>
                </div>

                <div class="adminpanel__c1-color_add">
                    <div class="adminpanel__input">
                        <div><label for="color_new" class="adminpanel__c1-stock_new">Select a already added color</label></div>
                        <label>Color Name</label>
                        <input type="text" id="color_name" placeholder="Color Name" />
                    </div>
                    <div class="adminpanel__input">
                        <label>Color Code(#)</label>
                        <input type="number" id="color_code" placeholder="Color Code" />
                    </div>
                </div>
                <!-- /color -->

                <div class="adminpanel__input">
                    <label>Stock Quantity</label>
                    <input type="number" id="stock_qty" placeholder="Quantity" />
                </div>
                <div class="adminpanel__input">
                    <label>Item Price($)</label>
                    <input type="number" id="stock_price" placeholder="Price" />
                </div>
                <div class="adminpanel__input">
                    <label>Item Discount($)</label>
                    <input type="number" id="stock_discount" placeholder="Discount Value">
                </div>

                <!-- Stock Images -->
                <div class="adminpanel__input">
                    <label>Images</label>
                    <div class="adminpanel__input-images">
                        <input type="file" id="stock_image1" accept="image/*" />
                        <input type="file" id="stock_image2" accept="image/*" />
                        <input type="file" id="stock_image3" accept="image/*" />
                        <input type="file" id="stock_image4" accept="image/*" />
                    </div>
                </div>
                <!-- /stock images -->

                <div class="adminpanel__input">
                    <button type="submit" class="adminpanel__c1-stock_submit" onclick="adminpanel__c1_stock_submit();">Upload</button>
                </div>

            </div>
        </div>
        <!-- edit products -->
    </div>

    <script src="script.js"></script>
</body>

</html>