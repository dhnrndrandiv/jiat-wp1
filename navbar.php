<?php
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <?php
    if (isset($_SESSION["u"])) {
        $session_data = $_SESSION["u"];

        $email = $_SESSION["u"]["email"];

        $user_dp = Database::search("SELECT * FROM `user_dp` WHERE `user_email`='" . $email . "'")->fetch_assoc();
    }
    ?>
    <div class="navbar" id="navbar">
        <div class="navbar__title blur-before" id="navbar__title">
            <p onclick="homepage();"><a href="index.php">GAP</a></p>
        </div>
        <div class="navbar__components blur-before" id="navbar__components">
            <label onclick="navbarMenu();" class="blur-before" id="navbar__components-menubtn1"><i class="bi bi-list"></i></label>
            <p onclick="search(x=2, category=18);"><a href="search.php?category=18">men</a></p>
            <p onclick="search(x=2, category=20);"><a href="search.php?category=20">women</a></p>
            <p>about us</p>
            <p>contact us</p>

            <input id="search-check" class="search-check" type="checkbox" />
            <div class="navbar__components-search blur-before" id="navbar__components-search">
                <input type="text" placeholder="Search" id="navbar__search">
                <label title="Search" for="search-check"><i class="bi bi-search"></i></label>
                <label onclick="search(x=1);"><i class="bi bi-search"></i></label>
            </div>

            <div class="navbar__components-cart">
                <label title="Cart" class="blur-before" id="navbar__components-cart_cart" onclick="cart();"><i class="bi bi-bag"></i></label>
                <label onclick="navbarMenu();"><i id="navbar__components-cart_menubtn2" class="bi bi-x menubtn menubtnhide" style="position: absolute; font-size: 30px;"></i><i id="navbar__components-cart_menubtn1" class="bi bi-list menubtn"></i></label>
            </div>

            <div class="navbar__title navbar__title-1 blur-before" id="navbar__title-1">
                <p onclick="homepage();"><a href="index.php">GAP</a></p>
            </div>

        </div>
        <div class="navbar__profile blur-before" id="navbar__profile">
            <?php
            if (empty($user_dp["img_src"])) {
            ?>
                <p id="navbar__profile-1" class="navbar__profile-p blur-before" title="Profile" style="<?php echo "display: flex"; ?>;" onclick="<?php
                                                                                                                                        if (isset($_SESSION["u"])) {
                                                                                                                                            echo "profileMenu";
                                                                                                                                        } else {
                                                                                                                                            echo "loginpage";
                                                                                                                                        }
                                                                                                                                        ?>(link='<?php echo $_SERVER['REQUEST_URI']; ?>');"><i class="bi bi-person"></i></p>
            <?php
            } else {
            ?>
                <img id="navbar__profile-1" class="navbar__profile-img blur-before" style="<?php echo "display: flex"; ?>;" src="<?php echo $user_dp["img_src"]; ?>" onclick="profileMenu();" />
            <?php
            }
            ?>
        </div>
    </div>
    <div class="navbar__menu-1" id="navbar__menu-1">
        <div class="navbar__menu-1_container" id="navbar__menu-1_container">
            <i class="bi bi-x productview__container-imgs_preview-closebtn" onclick="navbarMenu();"></i>
            <div class="productview__container-imgs_preview-close" onclick="navbarMenu();"></div>
            <a onclick="homepage();" href="index.php">home</a>
            <a href="search.php?category=18" onclick="search(x=2, category=18);">men</a>
            <a href="search.php?category=20" onclick="search(x=2, category=20);">women</a>
            <a>about us</a>
            <a>contact us</a>
            <a href="cart.php" onclick="cart();">cart</a>
        </div>
    </div>
    <div class="navbar__menu-profile" id="navbar__menu-profile">
        <div class="navbar__menu-profile_container" id="navbar__menu-profile_container">
            <i class="bi bi-x productview__container-imgs_preview-closebtn" onclick="profileMenu();"></i>
            <div class="productview__container-imgs_preview-close" onclick="profileMenu();"></div>
            <a class="navbar__menu-profile_container-btn1" href="userprofile.php" onclick="userProfile();">profile</a>
            <a onclick="logout();">log out</a>
        </div>
    </div>
</body>

</html>