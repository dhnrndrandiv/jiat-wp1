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
$plink="index.php";
if (isset($_COOKIE["plink"])){
    $plink=$_COOKIE["plink"];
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
    <title>Log in - GAP</title>
</head>

<body class="login">
    <?php include "preloader.php" ?>

    <div class="login__container">
        <div class="login__container-img">
            <img src="resources/images/2ac423e2-5323-11e8-9fed-0242ac110002.webp" alt="cloths" />
        </div>
        <div class="login__container-logo">
            <p onclick="homepage();">GAP</p>
        </div>
        <div class="login__loginform" id="login-form">
            <div class="login__form-container">
                <div class="login__form-container_title">
                    <label>Log in</label>
                </div>
                <?php
                $email = "";
                $password = "";

                if (isset($_COOKIE["email"])) {
                    $email = $_COOKIE["email"];
                }

                if (isset($_COOKIE["password"])) {
                    $password = $_COOKIE["password"];
                }
                ?>
                <div class="login__form-container_input login__form-container_input-width">
                    <label for="email">email</label>
                    <input id="email" type="email" placeholder="enter your email here" value="<?php echo $email; ?>" />
                    <p id="e_email">please enter your email</p>
                    <p id="e_wrong1">an account with this email address does not exist. please create an account</p>
                </div>
                <div class="login__form-container_input login__form-container_input-width">
                    <label for="password">password</label>
                    <input id="password" type="password" placeholder="enter your password here" value="<?php echo $password; ?>" />
                    <p id="e_password">please enter your password</p>
                </div>
                <div class="login__form-container_input login__form-container_input-check">
                    <input title="remember login info in this device" id="remember-me" type="checkbox" <?php if (!$email == "") { echo "checked"; } ?> />
                    <label title="remember login info in this device" for="remember-me">remember me</label>
                </div>
                <div class="login__form-container_input login__form-container_input-link align_to-end">
                    <a href="#0" title="reset password" onclick="forgotPassword();">forgot password?</a>
                </div>
                <div class="login__form-container_input login__form-container_input-button">
                    <button onclick="login(plink='<?php echo $plink; ?>');">log in</button>
                </div>
                <div class="login__form-container_input login__form-container_input-link">
                    <a href="#" onclick="switchForm();">create an account</a>
                </div>
                <p id="e_wrong">your email or password is incorrect. if you forgot your password please select forgt password. please create an account if you don't have an account.</p>
            </div>
        </div>

        <div id="container_agreement" class="login__form-container_agreement">
            <iframe src="agreement.php"></iframe>
            <div><button onclick="agreementAccept();">Accept agreement</button></div>
        </div>

        <div class="login__signupform login-form-switcher" id="signup-form">
            <div class="login__form-container">
                <div class="login__form-container_title">
                    <label>sign up</label>
                </div>
                <div class="login__form-container_input">
                    <label for="fname">first name</label>
                    <input id="fname" type="text" placeholder="enter your first name here" />
                    <p id="e_fname">please enter your first name</p>
                </div>
                <div class="login__form-container_input">
                    <label for="lname">Last name</label>
                    <input id="lname" type="text" placeholder="enter your last name here" />
                    <p id="e_lname">please enter your last name</p>
                </div>
                <div class="login__form-container_input login__form-container_input-width">
                    <label for="email1">email</label>
                    <input id="email1" type="email" placeholder="enter your email here"/>
                    <p id="e_email1">please enter a valid email address</p>
                </div>
                <div class="login__form-container_input login__form-container_input-width">
                    <label for="password1">password</label>
                    <input id="password1" type="password" placeholder="enter your password here" />
                    <p id="e_password1">please enter a valid password for your account. password should atleast have 8 letters</p>
                </div>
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

                            <option value="<?php echo $d["id"]; ?>"><?php echo $d["gender_name"]; ?></option>

                        <?php

                        }

                        ?>
                    </select>
                    <p id="e_gender">please select your gender</p>
                </div>
                <div class="login__form-container_input">
                    <label for="bday">Birthday</label>
                    <input id="bday" type="date" />
                    <p id="e_bday">please select your Birthday</p>
                </div>
                <div class="login__form-container_input login__form-container_input-link height-auto">
                    <a href="#0" onclick="showAgreement();">read the agreement</a>
                </div>
                <div class="login__form-container_input login__form-container_input-check height-auto">
                    <input id="agreement" type="checkbox" />
                    <label for="agreement">i accept the agreement</label>
                </div>
                <p id="e_agreement">you can't continue without agreeing to our agreement</p>
                <div class="login__form-container_input login__form-container_input-check height-auto">
                    <input title="remember login info in this device" id="remember-me1" type="checkbox" />
                    <label title="remember login info in this device" for="remember-me1">remember me</label>
                </div>
                <div class="login__form-container_input login__form-container_input-button">
                    <button id="signupbtn" onclick="signup();">sign up</button>
                </div>
                <div class="login__form-container_input login__form-container_input-link">
                    <a href="#" onclick="switchForm();">already has an account</a>
                </div>
                <p id="e_account-error">an account with this email is already exist. please sign in</p>
            </div>
        </div>
        <div class="login__form-container_verification" id="verification_container">
            <div class="login__form-container_verification-container login__form-container">
                <div class="login__form-container_input login__form-container_input-width">
                    <label for="verify">verification code</label>
                    <input id="verify" type="number" maxlength="6" placeholder="enter your verification code" />
                    <label style="color: #757575;">check your email for verification code</label>
                    <p id="e_verify">please enter verification code</p>
                    <div class="login__form-container_verification-container_buttons">
                        <button onclick="signupVerification(plink='<?php echo $plink; ?>');">verify</button>
                        <a href="#0" id="resend_code" onclick="resendVerify();">resend the code</a>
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
                        <button onclick="resetPassword();">change password</button>
                        <a href="#0" id="resend_code1" onclick="resendVerify1();">resend the code</a>
                    </div>
                </div>
            </div>
        </div>
        <?php
            if (isset($_SESSION["u"])) {
                $session_data = $_SESSION["u"];
                
                $email = $_SESSION["u"]["email"];

                $user_dp = Database::search("SELECT * FROM `user_dp` WHERE `user_email`='" .$email. "'")->fetch_assoc()["img_src"];
        
        ?>
        <div class="login__form-container_already-logged <?php echo "login__form-container_already-logged_show"; ?>">
            <p>you have already logged in</p>
            <div class="login__form-container_already-logged_profile">
                <div class="login__form-container_already-logged_profile-pic">
                    <?php
                    if (empty($user_dp)){
                    ?>
                    <p title="Profile" style="<?php echo "display: flex"; ?>;"><i class="bi bi-person"></i></p>
                    <?php
                    }else{
                    ?>
                    <img style="<?php echo "display: flex"; ?>;" src="<?php echo $user_dp; ?>"/>
                    <?php
                    }
                    ?>

                </div>
                <div class="login__form-container_already-logged_profile-details">
                    <label><?php echo $session_data["fname"]." ".$session_data["lname"]; ?></label>
                    <label><?php echo $email ?></label>
                </div>
            </div>
            <a href="#0" onclick="logout();">do you want to log out?</a>
            <p style="font-size: 14px; color: #757575;">or</p>
            <a href="#0" onclick="homepage();">continue with this account</a>
        </div>
        <?php 
            }
        ?>
    </div>

    <?php include "footer.php" ?>

    <script src="script.js"></script>
</body>

</html>