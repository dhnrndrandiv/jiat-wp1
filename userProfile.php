<?php
session_start();
require "connection.php";

if (isset($_SESSION["u"])) {
    $session_data = $_SESSION["u"];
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
    <title>User Profile - GAP</title>
</head>

<body class="profile">
    <?php include "preloader.php" ?>

    <?php include "navbar.php" ?>

    <div id="blur" class="blur-before">

        <div class="profile__container">

            <div class="profile__container-1">

                <div class="profile__container-1_selector">
                    <label id="profile__container-1_selector-personal" class="profile__container-1_selector-label profile__container-1_selector-label_selected" onclick="personalDetails();">personal details</label>
                    <div></div>
                    <label id="profile__container-1_selector-shipping1" class="profile__container-1_selector-label" onclick="shippingDetails1();">shipping address</label>
                    <div></div>
                    <label id="profile__container-1_selector-payment" class="profile__container-1_selector-label" onclick="paymentDetails();">payment details</label>
                </div>

            </div>

            <div class="profile__container-2">
                <div id="profile__container-2_personal" class="profile__container-2_content  profile__container-2_show">
                    <div class="profile__container-2_profile">
                        <div class="profile__container-2_pic blur-before" id="navbar__profile">
                            <div class="profile__container-2_pic-update"><i title="Change Profile Picture" class="bi bi-camera"></i></div>
                            <?php
                            if (empty($user_dp["img_src"])) {
                            ?>
                                <p id="profile-1" class="navbar__profile-p" title="Profile" style="<?php echo "display: flex"; ?>;" onclick=""><i class="bi bi-person"></i></p>
                            <?php
                            } else {
                            ?>
                                <img id="profile-1" class="navbar__profile-img" style="<?php echo "display: flex"; ?>;" src="<?php echo $user_dp["img_src"]; ?>" onclick="" />
                            <?php
                            }
                            ?>
                        </div>
                        <div class="profile__container-2_details">
                            <label><?php echo $session_data["fname"] . " " . $session_data["lname"]; ?></label>
                            <label id="email"><?php echo $email; ?></label>
                        </div>
                        <button onclick="logout();">log out</button>
                    </div>

                    <div class="profile__container-2_form">
                        <p>name</p>
                        <div class="login__form-container_input">
                            <label for="fname">first name</label>
                            <input id="fname" type="text" placeholder="enter your first name here" value="<?php echo $session_data["fname"]; ?>" />
                        </div>
                        <div class="login__form-container_input">
                            <label for="lname">Last name</label>
                            <input id="lname" type="text" placeholder="enter your last name here" value="<?php echo $session_data["lname"]; ?>" />
                        </div>
                        <div class="profile__container-2_form-line"></div>
                        <p onclick="loginScreen();">Change Password</p>     
                        <div class="login__form-container_input login__form-container_input-link" style="min-width: 100%;" >
                            <a href="#0" onclick="changePassword();" style="width: auto; text-transform: capitalize;">please click here to change password</a>
                        </div>
                        <div class="profile__container-2_form-line"></div>
                        <p>other details</p>
                        <div class="login__form-container_input">
                            <label for="gender">Gender</label>
                            <select id="gender">
                                <option value="0" hidden>Select gender</option>
                                <?php

                                $rs = Database::search("SELECT * FROM `gender`");
                                $n = $rs->num_rows;

                                for ($x = 0; $x < $n; $x++) {
                                    $d = $rs->fetch_assoc();

                                ?>

                                    <option value="<?php echo $d["id"]; ?>" <?php if ($d["id"] == $session_data["gender_id"]) {
                                                                                echo "selected";
                                                                            } ?>><?php echo $d["gender_name"]; ?></option>

                                <?php

                                }

                                ?>
                            </select>
                        </div>
                        <div class="login__form-container_input">
                            <label for="bday">Birthday</label>
                            <input id="bday" type="date" value="<?php echo $session_data["birthday"]; ?>" />
                        </div>
                        <div class="login__form-container_input login__form-container_input-button">
                            <button id="profile_save" onclick="userProfileSave();">save</button>
                        </div>
                    </div>
                </div>
                <div id="profile__container-2_shipping1" class="profile__container-2_content">
                    <?php
                    $address1_rs = Database::search("SELECT * FROM user_address
                    WHERE id=1 AND  user_email='" . $session_data["email"] . "'");
                    $address1_num = $address1_rs->num_rows;
                    $address1_d = $address1_rs->fetch_assoc();
                    ?>

                    <div class="profile__container-2_form">
                        <p>reciever's details</p>
                        <div class="login__form-container_input">
                            <label for="rname1">name</label>
                            <input id="rname1" type="text" placeholder="enter reciever's name here" value="<?php if ($address1_num == 1) {
                                                                                                                echo $address1_d["rname"];
                                                                                                            } else {
                                                                                                                echo $session_data["fname"] . ' ' . $session_data["lname"];
                                                                                                            } ?>" />
                        </div>
                        <div class="login__form-container_input">
                            <label for="mobnum1">mobile number</label>
                            <input id="mobnum1" type="number" placeholder="enter reciever's mobile number here" value="<?php if ($address1_num == 1) {
                                                                                                                            echo $address1_d["mobile_number"];
                                                                                                                        } ?>" />
                        </div>
                        <div class="profile__container-2_form-line"></div>
                        <p>reciever's address</p>
                        <div class="login__form-container_input" style="width: 100%;">
                            <label for="line1">address</label>
                            <textarea id="line1" placeholder="enter reciever's address here"><?php if ($address1_num == 1) {
                                                                                                    echo $address1_d["address"];
                                                                                                } ?></textarea>
                        </div>
                        <div class="login__form-container_input">
                            <label for="city1">city</label>
                            <select id="city1">
                                <option value="0" hidden>Select city</option>
                                <?php

                                $ds = Database::search("SELECT * FROM `district` ORDER BY `district_name` ASC");
                                $nd = $ds->num_rows;

                                for ($y = 0; $y < $nd; $y++) {
                                    $d = $ds->fetch_assoc();

                                    $d_name = $d["district_name"];

                                ?>

                                    <optgroup label="<?php echo $d_name; ?> district">
                                        <?php

                                        $cs = Database::search("SELECT * FROM `city` where `district_id`='" . $d["id"] . "'  ORDER BY `city_name` ASC");
                                        $n = $cs->num_rows;

                                        for ($x = 0; $x < $n; $x++) {
                                            $c = $cs->fetch_assoc();

                                        ?>

                                            <option value="<?php echo $c["id"]; ?>" <?php if ($address1_num == 1) {
                                                                                        if ($c["id"] == $address1_d["city_id"]) {
                                                                                            echo "selected";
                                                                                        }
                                                                                    } ?>><?php echo $c["city_name"] . ', ' . $d_name . ' district'; ?></option>

                                        <?php

                                        }

                                        ?>
                                        < /optgroup>

                                        <?php

                                    }

                                        ?>
                            </select>
                        </div>
                        <div class="login__form-container_input">
                            <label for="pcode1">postal code</label>
                            <input id="pcode1" type="number" placeholder="enter reciever's postal code here" value="<?php if ($address1_num == 1) {
                                                                                                                        echo $address1_d["postal_code"];
                                                                                                                    } ?>" />
                        </div>
                        <div class="login__form-container_input login__form-container_input-button">
                            <button id="address_save" onclick="signup();">save</button>
                        </div>
                    </div>
                </div>

                <div id="profile__container-2_payment" class="profile__container-2_content">

                    <div class="profile__container-2_form">
                        <?php
                        $card1_rs = Database::search("SELECT * FROM card_info
                    WHERE id=1 AND  user_email='" . $session_data["email"] . "'");
                        $card1_num = $card1_rs->num_rows;
                        $card1_d = $card1_rs->fetch_assoc();
                        ?>
                        <p>payment details</p>
                        <div class="login__form-container_input">
                            <label for="cname1">name on the card</label>
                            <input id="cname1" type="text" placeholder="enter reciever's name here" value="<?php if ($card1_num == 1) {
                                                                                                                echo $card1_d["name"];
                                                                                                            } ?>" />
                        </div>
                        <div class="login__form-container_input">
                            <label for="pcode1">card number</label>
                            <input id="pcode1" type="number" placeholder="enter your credit card number here" value="<?php if ($card1_num == 1) {
                                                                                                                            echo $card1_d["card_number"];
                                                                                                                        } ?>" />
                        </div>
                        <div class="login__form-container_input login__form-container_input-button">
                            <button id="card_save" onclick="signup();">save</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="login__form-container_verification login__form-container_forgot-password" id="reset_password_container">
                <div class="login__form-container_verification-container login__form-container">
                    <div class="login__form-container_input login__form-container_input-width">
                        <label for="verify1">verification code</label>
                        <input id="verify1" type="number" maxlength="6" placeholder="enter your verification code" />
                        <label style="color: #757575;">check your email for verification code</label>
                        <p id="e_verify1">please enter verification code</p>
                        <label for="new_password">new password</label>
                        <input id="new_password" type="password" placeholder="enter your new password here" />
                        <p id="e_new_password">please enter a valid password for your account. password should atleast have 8 letters</p>
                        <div class="login__form-container_verification-container_buttons">
                            <button onclick="updatePassword();">change password</button>
                            <a href="#0" id="resend_code1" onclick="resendVerify2();">resend the code</a>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <div class="index__c2-spacer"></div>
        <?php include "footer.php" ?>
    </div>
    <script src="script.js"></script>
</body>

</html>