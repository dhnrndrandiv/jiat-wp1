window.addEventListener("scroll", function () {
    document.getElementById("navbar").classList.toggle("navbar__scroll-1", window.scrollY > 40);
    document.getElementById("navbar__menu-1_container").classList.toggle("navbar__menu-scroll_1", window.scrollY > 40);
    document.getElementById("navbar__menu-profile_container").classList.toggle("navbar__menu-scroll_1", window.scrollY > 40);
    document.getElementById("search__scroll").classList.toggle("search__scroll-show", window.scrollY > 40);
});

window.addEventListener("load", function () {
    document.getElementById("preloader").style.opacity = "0%";
    document.getElementById("preloader").style.pointerEvents = "none";
    document.getElementById("preloader_dark").style.width = "0vw";
});

function t() {
    alert("ok");
}

function switchForm() {
    var loginform = document.getElementById("login-form");
    var signupform = document.getElementById("signup-form");

    loginform.classList.toggle("login-form-switcher");
    signupform.classList.toggle("login-form-switcher");
}

function homepage() {
    loadingBlackScreen();
    setTimeout(() => { window.location = "index.php" }, 500);
}
function loginpage(link) {
    document.cookie = "plink=" + link;
    loadingBlackScreen();
    setTimeout(() => { window.location = "login.php" }, 500);
    // window.open("login.php");
}
function userProfile() {
    loadingBlackScreen();
    setTimeout(() => { window.location = "userProfile.php" }, 500);
}

function loadPrevious() {
    loadingBlackScreen();
    setTimeout(() => { window.history.back() }, 500);
}


function showAgreement() {
    document.getElementById("container_agreement").style.opacity = "100%";
    document.getElementById("container_agreement").style.pointerEvents = "all";
}
function agreementAccept() {
    document.getElementById("agreement").checked = true;
    document.getElementById("container_agreement").style.opacity = "0%";
    document.getElementById("container_agreement").style.pointerEvents = "none";
}
function loadingScreen() {
    document.getElementById("loading_container").style.pointerEvents = "all";
    document.getElementById("loading_container_2").style.width = "100vw";
    document.getElementById("loading_container_p").style.opacity = "100%";
}
function loadingScreenClose() {
    document.getElementById("loading_container_p").style.opacity = "0%";
    document.getElementById("loading_container").style.pointerEvents = "none";
    document.getElementById("loading_container_2").style.width = "0vw";
}
function loadingBlackScreen() {
    document.getElementById("loading-black_container").style.pointerEvents = "all";
    document.getElementById("loading-black_container_2").style.width = "100vw";
    document.getElementById("loading-black_container_p").style.opacity = "100%";
}
function loadingBlackScreenClose() {
    document.getElementById("loading-black_container_p").style.opacity = "0%";
    document.getElementById("loading-black_container").style.pointerEvents = "none";
    document.getElementById("loading-black_container_2").style.width = "0vw";
}
function loggingOutScreen() {
    document.getElementById("logging-out_container").style.pointerEvents = "all";
    document.getElementById("logging-out_container_2").style.width = "100vw";
    document.getElementById("logging-out_container_p").style.opacity = "100%";
}
function welcomeScreen(plink) {
    document.getElementById("welcome_container").style.pointerEvents = "all";
    document.getElementById("welcome_container").style.opacity = "100%";
    document.getElementById("welcome_container_p1").style.opacity = "0%";
    document.getElementById("welcome_container_p2").style.opacity = "100%";

    setTimeout(() => { window.location = plink }, 3000);
}
function loginScreen(link) {

    document.getElementById("login_container").style.pointerEvents = "all";
    document.getElementById("login_container").style.opacity = "100%";

    setTimeout(() => { loginpage(link = link) }, 2500);
}
function addtocartScreen() {
    document.getElementById("addtocart_container").style.pointerEvents = "all";
    document.getElementById("addtocart_container_2").style.width = "100vw";
    document.getElementById("addtocart_container_p1").style.opacity = "100%";
}
function addtocartScreenClose() {
    setTimeout(() => {
        document.getElementById("addtocart_container_p1").style.opacity = "0%";
    }, 500);
    setTimeout(() => {
        document.getElementById("addtocart_container_p2").style.opacity = "100%";
    }, 1000);


    setTimeout(() => {
        document.getElementById("addtocart_container").style.pointerEvents = "none";
        document.getElementById("addtocart_container_2").style.width = "0vw";
        document.getElementById("addtocart_container_p2").style.opacity = "0%";
    }, 2000);

}


function profileMenu() {
    document.getElementById("navbar__menu-profile_container").classList.toggle("navbar__menu-profile_container-show");
    document.getElementById("navbar__profile").classList.toggle("navbar__profile-margin");
    document.getElementById("blur").classList.toggle("blur-after");
    document.getElementById("navbar__components").classList.toggle("blur-after");
    document.getElementById("navbar__title-1").classList.toggle("blur-after");
    document.getElementById("navbar__title").classList.toggle("blur-after");
    document.getElementById("navbar__profile").classList.toggle("blur-after-530");
}
function navbarMenu() {
    document.getElementById("navbar__menu-1_container").classList.toggle("navbar__menu-1_container-show");
    document.getElementById("blur").classList.toggle("blur-after");
    document.getElementById("navbar__profile-1").classList.toggle("blur-after");
    document.getElementById("navbar__title-1").classList.toggle("blur-after");
    document.getElementById("navbar__title").classList.toggle("blur-after");
    document.getElementById("navbar__components-search").classList.toggle("blur-after");
    document.getElementById("navbar__components-cart_cart").classList.toggle("blur-after");
    document.getElementById("navbar__components-menubtn1").classList.toggle("blur-after");
    document.getElementById("navbar__components-cart_menubtn1").classList.toggle("menubtnhide");
    document.getElementById("navbar__components-cart_menubtn2").classList.toggle("menubtnhide");
}
//

//

function adminpanel__c1_stock_submit() {
    var product_new = document.getElementById("product_new");
    var stock_product_id = document.getElementById("stock_product_id");
    var product_name = document.getElementById("product_name");

    var type_new = document.getElementById("type_new");
    var product_type_id = document.getElementById("product_type_id");
    var type_name = document.getElementById("type_name");

    var category_new = document.getElementById("category_new");
    var product_category_id = document.getElementById("product_category_id");
    var category_name = document.getElementById("category_name");
    var category_image = document.getElementById("category_image");

    var product_description = document.getElementById("product_description");

    var color_new = document.getElementById("color_new");
    var stock_color_id = document.getElementById("stock_color_id");
    var color_name = document.getElementById("color_name");
    var color_code = document.getElementById("color_code");

    var stock_qty = document.getElementById("stock_qty");
    var stock_price = document.getElementById("stock_price");
    var stock_discount = document.getElementById("stock_discount");

    var stock_image1 = document.getElementById("stock_image1");
    var stock_image2 = document.getElementById("stock_image2");
    var stock_image3 = document.getElementById("stock_image3");
    var stock_image4 = document.getElementById("stock_image4");

    var f = new FormData();

    f.append("product_new", product_new.checked);
    f.append("stock_product_id", stock_product_id.value);
    f.append("product_name", product_name.value);

    f.append("type_new", type_new.checked);
    f.append("product_type_id", product_type_id.value);
    f.append("type_name", type_name.value);

    f.append("category_new", category_new.checked);
    f.append("product_category_id", product_category_id.value);
    f.append("category_name", category_name.value);
    f.append("category_image", category_image.files[0]);

    f.append("product_description", product_description.value);

    f.append("color_new", color_new.checked);
    f.append("stock_color_id", stock_color_id.value);
    f.append("color_name", color_name.value);
    f.append("color_code", color_code.value);

    f.append("stock_qty", stock_qty.value);
    f.append("stock_price", stock_price.value);
    f.append("stock_discount", stock_discount.value);

    f.append("stock_image1", stock_image1.files[0]);
    f.append("stock_image2", stock_image2.files[0]);
    f.append("stock_image3", stock_image3.files[0]);
    f.append("stock_image4", stock_image4.files[0]);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                alert("Stock added successfully");
                window.location = "adminPanel.php";
            } else if (t == "please reload") {
                alert("Stock not added successfully \nPress ok to reload");
                window.location = "adminPanel.php";
            } else {
                alert(t);
            }
        }
    };

    r.open("POST", "stockUploadProcess.php", true);
    r.send(f);
}


function login(plink) {

    var email = document.getElementById("email");
    var password = document.getElementById("password");

    var rememberme = document.getElementById("remember-me");

    if (email.value == "") {
        email.style.border = "2px solid rgba(246,60,60,0.5)";
        document.getElementById("e_email").style.display = "block";
    } else {
        email.style.border = "none";
        document.getElementById("e_email").style.display = "none";
    }
    if (password.value.length < 8) {
        password.style.border = "2px solid rgba(246,60,60,0.5)";
        document.getElementById("e_password").style.display = "block";
    } else {
        password.style.border = "none";
        document.getElementById("e_password").style.display = "none";
    }

    if (!email == "" && password.value.length >= 8) {

        loadingScreen();

        var f = new FormData();

        f.append("email", email.value);
        f.append("password", password.value);

        f.append("rememberme", rememberme.checked);

        var r = new XMLHttpRequest();

        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;
                if (t == "email_is_not_valid") {
                    email.style.border = "2px solid rgba(246,60,60,0.5)";
                    document.getElementById("e_email").style.display = "block";
                    loadingScreenClose();
                } else if (t == "wrong") {
                    document.getElementById("e_wrong").style.display = "block";
                    loadingScreenClose();
                } else if (t == "success") {
                    document.getElementById("e_wrong").style.display = "none";
                    document.cookie = "plink= ; max-age=-1";
                    welcomeScreen(plink);
                } else if (t == "verify") {
                    document.getElementById("email1").value = email.value;
                    document.getElementById("password1").value = password.value;
                    resendVerify();
                    showVerification();
                    loadingScreenClose();
                } else {
                    loadingScreenClose();
                    alert(t);
                }
            }
        }

        r.open("POST", "loginProcess.php", true);
        r.send(f);
    }
}


function signup() {

    var signupbtn = document.getElementById("signupbtn");
    signupbtn.style.pointerEvents = "none";

    loadingScreen();

    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");

    var email = document.getElementById("email1");
    var password = document.getElementById("password1");

    var gender = document.getElementById("gender");
    var bday = document.getElementById("bday");

    var agreement = document.getElementById("agreement");
    var rememberme = document.getElementById("remember-me1");
    {
        if (fname.value == "") {
            fname.style.border = "2px solid rgba(246,60,60,0.5)";
            document.getElementById("e_fname").style.display = "block";
        } else {
            fname.style.border = "none";
            document.getElementById("e_fname").style.display = "none";
        }
        if (lname.value == "") {
            lname.style.border = "2px solid rgba(246,60,60,0.5)";
            document.getElementById("e_lname").style.display = "block";
        } else {
            lname.style.border = "none";
            document.getElementById("e_lname").style.display = "none";
        }
        if (email.value == "") {
            email.style.border = "2px solid rgba(246,60,60,0.5)";
            document.getElementById("e_email1").style.display = "block";
        } else {
            email.style.border = "none";
            document.getElementById("e_email1").style.display = "none";
        }
        if (password.value.length < 8) {
            password.style.border = "2px solid rgba(246,60,60,0.5)";
            document.getElementById("e_password1").style.display = "block";
        } else {
            password.style.border = "none";
            document.getElementById("e_password1").style.display = "none";
        }
        if (gender.value == "0") {
            gender.style.border = "2px solid rgba(246,60,60,0.5)";
            document.getElementById("e_gender").style.display = "block";
        } else {
            gender.style.border = "none";
            document.getElementById("e_gender").style.display = "none";
        }
        if (bday.value == "") {
            bday.style.border = "2px solid rgba(246,60,60,0.5)";
            document.getElementById("e_bday").style.display = "block";
        } else {
            bday.style.border = "none";
            document.getElementById("e_bday").style.display = "none";
        }
        if (agreement.checked == false) {
            agreement.style.border = "2px solid rgba(246,60,60,0.5)";
            document.getElementById("e_agreement").style.display = "block";
        } else {
            agreement.style.border = "2px solid #757575";
            document.getElementById("e_agreement").style.display = "none";
        }
    }



    if (!fname.value == "" && !lname.value == "" && !email == "" && password.value.length >= 8 && !gender.value == "0" && !bday.value == "" && agreement.checked == true) {

        var f = new FormData();


        f.append("fname", fname.value);
        f.append("lname", lname.value);

        f.append("email", email.value);
        f.append("password", password.value);

        f.append("gender", gender.value);
        f.append("bday", bday.value);

        f.append("rememberme", rememberme.checked);


        var r = new XMLHttpRequest();

        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;
                if (t == "email_is_not_valid") {
                    email.style.border = "2px solid rgba(246,60,60,0.5)";
                    document.getElementById("e_email1").style.display = "block";
                    signupbtn.style.pointerEvents = "all";
                    loadingScreenClose();
                } else if (t == "email_already_exist") {
                    document.getElementById("e_account-error").style.display = "block";
                    signupbtn.style.pointerEvents = "all";
                    loadingScreenClose();
                } else if (t == "success") {
                    document.getElementById("e_account-error").style.display = "none";
                    loadingScreenClose();
                    showVerification();
                } else {
                    document.getElementById("e_account-error").style.display = "none";
                    signupbtn.style.pointerEvents = "all";
                    loadingScreenClose();
                    alert(t);
                }
            }
        }

        r.open("POST", "signupProcess.php", true);
        r.send(f);
    } else {
        signupbtn.style.pointerEvents = "all";
        loadingScreenClose();
    }
}
function showVerification() {
    var verification_container = document.getElementById("verification_container");

    verification_container.style.opacity = "100%";
    verification_container.style.pointerEvents = "all";

}
function signupVerification(plink) {

    var email = document.getElementById("email1");
    var verify = document.getElementById("verify");

    var password = document.getElementById("password1");
    var rememberme = document.getElementById("remember-me1");

    if (verify.value.length == 6) {
        loadingScreen();

        document.getElementById("e_verify").style.display = "none";

        var f = new FormData();

        f.append("email", email.value);
        f.append("verify", verify.value);

        var r = new XMLHttpRequest();

        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;
                if (t == "verified") {


                    var lf = new FormData();

                    lf.append("email", email.value);
                    lf.append("password", password.value);

                    lf.append("rememberme", rememberme.checked);

                    var lr = new XMLHttpRequest();

                    lr.onreadystatechange = function () {
                        if (lr.readyState == 4 && lr.status == 200) {
                            var lt = lr.responseText;
                            if (lt == "success") {
                                welcomeScreen(plink);
                            } else {
                                alert(lt);
                            }
                        }
                    }

                    lr.open("POST", "loginProcess.php", true);
                    lr.send(lf);



                } else if (t == "not_verified") {
                    document.getElementById("e_verify").style.display = "block";
                    loadingScreenClose();
                } else {
                    alert(t);
                    loadingScreenClose();
                }
            }
        }

        r.open("POST", "signupVerification.php", true);
        r.send(f);

    } else {
        document.getElementById("e_verify").style.display = "block";
    }
}

function resendVerify() {

    var time_left = 30;
    var resend_code = document.getElementById("resend_code");

    resend_code.style.pointerEvents = "none";
    resend_code.innerHTML = "sending";
    resend_code.style.color = "#757575";

    var email = document.getElementById("email1");

    var f = new FormData();

    f.append("email", email.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {

                var timer = setInterval(countdown, 1000);

                function countdown() {
                    if (time_left == 0) {
                        resend_code.innerHTML = "resend the code";
                        resend_code.style.pointerEvents = "all";
                        resend_code.style.color = "#000";
                        clearInterval(timer);
                    } else {
                        resend_code.innerHTML = "wait " + time_left + "s to resend";
                        time_left = time_left - 1;
                    }
                }

            } else {

                alert(t);

            }
        }
    }

    r.open("POST", "sendVerification.php", true);
    r.send(f);

}

function resendVerify1() {

    var time_left = 30;
    var resend_code = document.getElementById("resend_code1");

    resend_code.style.pointerEvents = "none";
    resend_code.innerHTML = "sending";
    resend_code.style.color = "#757575";

    var email = document.getElementById("email");

    var f = new FormData();

    f.append("email", email.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {

                var timer = setInterval(countdown, 1000);

                function countdown() {
                    if (time_left == 0) {
                        resend_code.innerHTML = "resend the code";
                        resend_code.style.pointerEvents = "all";
                        resend_code.style.color = "#000";
                        clearInterval(timer);
                    } else {
                        resend_code.innerHTML = "wait " + time_left + "s to resend";
                        time_left = time_left - 1;
                    }
                }

            } else {

                alert(t);

            }
        }
    }

    r.open("POST", "sendVerification.php", true);
    r.send(f);
}

function resendVerify2() {

    var time_left = 30;
    var resend_code = document.getElementById("resend_code1");

    resend_code.style.pointerEvents = "none";
    resend_code.innerHTML = "sending";
    resend_code.style.color = "#757575";



    var f = new FormData();

    f.append("email", document.getElementById("email").innerHTML);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {

                var timer = setInterval(countdown, 1000);

                function countdown() {
                    if (time_left == 0) {
                        resend_code.innerHTML = "resend the code";
                        resend_code.style.pointerEvents = "all";
                        resend_code.style.color = "#000";
                        clearInterval(timer);
                    } else {
                        resend_code.innerHTML = "wait " + time_left + "s to resend";
                        time_left = time_left - 1;
                    }
                }

            } else {

                alert(t);

            }
        }
    }

    r.open("POST", "sendVerification.php", true);
    r.send(f);

}

function changePassword() {
    var email = document.getElementById("email");

    loadingScreen();

    var f = new FormData();

    f.append("email", email.innerHTML);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                loadingScreenClose();
                document.getElementById("reset_password_container").style.opacity = "100%";
                document.getElementById("reset_password_container").style.pointerEvents = "all";

            } else {
                loadingScreenClose();
                alert(t);
            }
        }
    }

    r.open("POST", "forgotPasswordProcess.php", true);
    r.send(f);



}

function forgotPassword() {
    var email = document.getElementById("email");

    if (email.value == "") {
        email.style.border = "2px solid rgba(246,60,60,0.5)";
        document.getElementById("e_email").style.display = "block";
    } else {
        email.style.border = "none";
        document.getElementById("e_email").style.display = "none";
    }

    if (!email == "") {

        loadingScreen();

        var f = new FormData();

        f.append("email", email.value);
        f.append("verify1", verify1.value);
        f.append("new_password", new_password.value);

        var r = new XMLHttpRequest();

        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;
                if (t == "email_is_not_valid") {
                    email.style.border = "2px solid rgba(246,60,60,0.5)";
                    document.getElementById("e_email").style.display = "block";
                    loadingScreenClose();
                } else if (t == "wrong") {
                    email.style.border = "2px solid rgba(246,60,60,0.5)";
                    document.getElementById("e_wrong1").style.display = "block";
                    loadingScreenClose();
                } else if (t == "success") {
                    loadingScreenClose();
                    document.getElementById("e_wrong1").style.display = "none";
                    document.getElementById("reset_password_container").style.opacity = "100%";
                    document.getElementById("reset_password_container").style.pointerEvents = "all";

                } else {
                    loadingScreenClose();
                    alert(t);
                }
            }
        }

        r.open("POST", "forgotPasswordProcess.php", true);
        r.send(f);

    }
}

function resetPassword() {
    var email = document.getElementById("email");
    var new_password = document.getElementById("new_password");
    var verify1 = document.getElementById("verify1");

    if (verify1.value.length !== 6) {
        verify1.style.border = "2px solid rgba(246,60,60,0.5)";
        document.getElementById("e_verify1").style.display = "block";
    } else {
        verify1.style.border = "2px solid #757575";
        document.getElementById("e_verify1").style.display = "none";
    }
    if (new_password.value.length < 8) {
        new_password.style.border = "2px solid rgba(246,60,60,0.5)";
        document.getElementById("e_new_password").style.display = "block";
    } else {
        new_password.style.border = "2px solid #757575";
        document.getElementById("e_new_password").style.display = "none";
    }

    if (new_password.value.length >= 8) {

        loadingScreen();

        var f = new FormData();

        f.append("email", email.innerHTML);
        f.append("verify1", verify1.value);
        f.append("new_password", new_password.value);

        var r = new XMLHttpRequest();

        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;
                if (t == "wrong") {
                    verify1.style.border = "2px solid rgba(246,60,60,0.5)";
                    document.getElementById("e_verify1").style.display = "block";
                    loadingScreenClose();
                } else if (t == "success") {
                    verify1.style.border = "2px solid #757575";
                    document.getElementById("e_verify1").style.display = "none";
                    loginScreen();
                } else {
                    loadingScreenClose();
                    alert(t);
                }
            }
        }

        r.open("POST", "resetPasswordProcess.php", true);
        r.send(f);
    }
}
function updatePassword() {
    var email = document.getElementById("email");
    var new_password = document.getElementById("new_password");
    var verify1 = document.getElementById("verify1");

    if (verify1.value.length !== 6) {
        verify1.style.border = "2px solid rgba(246,60,60,0.5)";
        document.getElementById("e_verify1").style.display = "block";
    } else {
        verify1.style.border = "2px solid #757575";
        document.getElementById("e_verify1").style.display = "none";
    }
    if (new_password.value.length < 8) {
        new_password.style.border = "2px solid rgba(246,60,60,0.5)";
        document.getElementById("e_new_password").style.display = "block";
    } else {
        new_password.style.border = "2px solid #757575";
        document.getElementById("e_new_password").style.display = "none";
    }

    if (new_password.value.length >= 8) {

        loadingScreen();

        var f = new FormData();

        f.append("email", email.innerHTML);
        f.append("verify1", verify1.value);
        f.append("new_password", new_password.value);

        var r = new XMLHttpRequest();

        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;
                if (t == "wrong") {
                    verify1.style.border = "2px solid rgba(246,60,60,0.5)";
                    document.getElementById("e_verify1").style.display = "block";
                    loadingScreenClose();
                } else if (t == "success") {
                    verify1.style.border = "2px solid #757575";
                    document.getElementById("e_verify1").style.display = "none";
                    document.getElementById("reset_password_container").style.opacity = "0%";
                    document.getElementById("reset_password_container").style.pointerEvents = "none";
                    loadingScreenClose();
                } else {
                    loadingScreenClose();
                    alert(t);
                }
            }
        }

        r.open("POST", "resetPasswordProcess.php", true);
        r.send(f);
    }
}
function logout() {
    loggingOutScreen();

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;

            if (t == "success") {
                setTimeout(() => { location.reload() }, 1000);
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "logoutProcess.php", true);
    r.send();

}

function productView(id, pid) {
    loadingBlackScreen();
    setTimeout(() => { window.location = "productView.php?id=" + id + "&pid=" + pid }, 500);
}
function cart() {
    loadingBlackScreen();
    setTimeout(() => { window.location = "cart.php" }, 500);
}


var product_view_image_count = 1;

function productViewImgChange(img) {

    var img_main = document.getElementById("product_img_main");
    var img1 = document.getElementById("product_img1");
    var img2 = document.getElementById("product_img2");
    var img3 = document.getElementById("product_img3");
    var img4 = document.getElementById("product_img4");

    if (img == 1) {
        img_main.src = img1.src;

        img1.classList.add("img-inactive");
        img2.classList.remove("img-inactive");
        img3.classList.remove("img-inactive");
        img4.classList.remove("img-inactive");

        product_view_image_count = 1;
    } else if (img == 2) {
        img_main.src = img2.src;

        img1.classList.remove("img-inactive");
        img2.classList.add("img-inactive");
        img3.classList.remove("img-inactive");
        img4.classList.remove("img-inactive");

        product_view_image_count = 2;
    } else if (img == 3) {
        img_main.src = img3.src;

        img1.classList.remove("img-inactive");
        img2.classList.remove("img-inactive");
        img3.classList.add("img-inactive");
        img4.classList.remove("img-inactive");

        product_view_image_count = 3;
    } else if (img == 4) {
        img_main.src = img4.src;

        img1.classList.remove("img-inactive");
        img2.classList.remove("img-inactive");
        img3.classList.remove("img-inactive");
        img4.classList.add("img-inactive");

        product_view_image_count = 4;
    }

}

var check_s = document.getElementById("size_s");
var check_m = document.getElementById("size_m");
var check_l = document.getElementById("size_l");

var button_s = document.getElementById("sizeb_s");
var button_m = document.getElementById("sizeb_m");
var button_l = document.getElementById("sizeb_l");

var qty_s_container = document.getElementById("qty_s_container");
var qty_m_container = document.getElementById("qty_m_container");
var qty_l_container = document.getElementById("qty_l_container");

var i_qty_s = document.getElementById("qty_s");
var i_qty_m = document.getElementById("qty_m");
var i_qty_l = document.getElementById("qty_l");


function productViewSize(size) {

    document.getElementById("productview__container-details_buttons").classList.add("productview__container-details_show");
    document.getElementById("productview__container-details_qty").classList.add("productview__container-details_show");

    if (size == "s") {
        check_s.checked = true;
        check_m.checked = false;
        check_l.checked = false;

        button_s.classList.add("productview__container-details_size-selector_label-selected");
        button_m.classList.remove("productview__container-details_size-selector_label-selected");
        button_l.classList.remove("productview__container-details_size-selector_label-selected");

        qty_s_container.style.display = "flex";
        qty_m_container.style.display = "none";
        qty_l_container.style.display = "none";
    } else if (size == "m") {
        check_s.checked = false;
        check_m.checked = true;
        check_l.checked = false;

        button_s.classList.remove("productview__container-details_size-selector_label-selected");
        button_m.classList.add("productview__container-details_size-selector_label-selected");
        button_l.classList.remove("productview__container-details_size-selector_label-selected");

        qty_s_container.style.display = "none";
        qty_m_container.style.display = "flex";
        qty_l_container.style.display = "none";
    } else if (size == "l") {
        check_s.checked = false;
        check_m.checked = false;
        check_l.checked = true;

        button_s.classList.remove("productview__container-details_size-selector_label-selected");
        button_m.classList.remove("productview__container-details_size-selector_label-selected");
        button_l.classList.add("productview__container-details_size-selector_label-selected");

        qty_s_container.style.display = "none";
        qty_m_container.style.display = "none";
        qty_l_container.style.display = "flex";
    }
}

function qtycheck(size, max) {

    setTimeout(() => {
        if (size == 1) {
            if (i_qty_s.value > max) {
                i_qty_s.value = max;
            } else if (i_qty_s.value < 1) {
                i_qty_s.value = 1;
            }
        }
        if (size == 2) {
            if (i_qty_m.value > max) {
                i_qty_m.value = max;
            } else if (i_qty_m.value < 1) {
                i_qty_m.value = 1;
            }
        }
        if (size == 3) {
            if (i_qty_l.value > max) {
                i_qty_l.value = max;
            } else if (i_qty_l.value < 1) {
                i_qty_l.value = 1;
            }
        }

    }, 100);
}

function addToCart(stock_id, product_id) {
    addtocartScreen();
    if (check_s.checked == true) {
        var product_size = "s";
        var qty = i_qty_s.value;
    } else if (check_m.checked == true) {
        var product_size = "m";
        var qty = i_qty_m.value;
    } else if (check_l.checked == true) {
        var product_size = "l";
        var qty = i_qty_l.value;
    }

    var f = new FormData();

    f.append("stock_id", stock_id);
    f.append("product_id", product_id);
    f.append("size", product_size);
    f.append("qty", qty);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                document.getElementById("addtocart_container_p2").innerHTML = "item added to cart";
                addtocartScreenClose();
            } else {
                document.getElementById("addtocart_container_p2").innerHTML = "something is wrong";
                addtocartScreenClose();
            }
        }
    }

    r.open("POST", "addToCartProcess.php", true);
    r.send(f);
}

function addToCartQuick(stock_id) {
    addtocartScreen();


    var f = new FormData();

    f.append("stock_id", stock_id);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);
            if (t == "success") {
                document.getElementById("addtocart_container_p2").innerHTML = "item added to cart";
                addtocartScreenClose();
            } else {
                document.getElementById("addtocart_container_p2").innerHTML = "something is wrong";
                addtocartScreenClose();
            }
        }
    }

    r.open("POST", "addToCartQuickProcess.php", true);
    r.send(f);

}


function previewImage() {
    var img = document.getElementById("product_img_preview");
    var container = document.getElementById("productview__container-imgs_preview");
    var img_main = document.getElementById("product_img_main");

    container.style.opacity = "100%";
    container.style.pointerEvents = "all";
    document.getElementById("blur").classList.add("blur-after");
    document.getElementById("navbar").style.filter = "blur(5px)";

    img.src = img_main.src;
}

function closePreviewImage() {
    var container = document.getElementById("productview__container-imgs_preview");

    container.style.opacity = "0%";
    container.style.pointerEvents = "none";
    document.getElementById("blur").classList.remove("blur-after");
    document.getElementById("navbar").style.filter = "blur(0px)";
}

function nextPreviewImage() {
    var img2 = document.getElementById("product_img2");
    var img3 = document.getElementById("product_img3");
    var img4 = document.getElementById("product_img4");

    if (product_view_image_count == 1) {
        if (img2.alt == "0") {
            productViewImgChange(img = 1);
            previewImage();
        } else {
            productViewImgChange(img = 2);
            previewImage();
        }
    } else if (product_view_image_count == 2) {
        if (img3.alt == "0") {
            productViewImgChange(img = 1);
            previewImage();
        } else {
            productViewImgChange(img = 3);
            previewImage();
        }
    } else if (product_view_image_count == 3) {
        if (img4.alt == "0") {
            productViewImgChange(img = 1);
            previewImage();
        } else {
            productViewImgChange(img = 4);
            previewImage();
        }
    } else if (product_view_image_count == 4) {
        productViewImgChange(img = 1);
        previewImage();
    }
}

function previousPreviewImage() {
    var img2 = document.getElementById("product_img2");
    var img3 = document.getElementById("product_img3");
    var img4 = document.getElementById("product_img4");

    if (product_view_image_count == 1) {

        if (img4.alt == "0") {
            if (img3.alt == "0") {
                if (img2.alt == "0") {
                    productViewImgChange(img = 1);
                    previewImage();
                } else {
                    productViewImgChange(img = 2);
                    previewImage();
                }
            } else {
                productViewImgChange(img = 3);
                previewImage();
            }
        } else {
            productViewImgChange(img = 4);
            previewImage();
        }

    } else if (product_view_image_count == 2) {

        productViewImgChange(img = 1);
        previewImage();

    } else if (product_view_image_count == 3) {

        if (img2.alt == "0") {
            productViewImgChange(img = 1);
            previewImage();
        } else {
            productViewImgChange(img = 2);
            previewImage();
        }

    } else if (product_view_image_count == 4) {

        if (img3.alt == "0") {
            if (img2.alt == "0") {
                productViewImgChange(img = 1);
                previewImage();
            } else {
                productViewImgChange(img = 2);
                previewImage();
            }
        } else {
            productViewImgChange(img = 3);
            previewImage();
        }

    }
}

var navbar__search = document.getElementById("navbar__search");

navbar__search.addEventListener("keypress", function (event) {
    if (event.key === "Enter") {
        search(x = 1);
    }
});

function search(x, category) {
    loadingBlackScreen();

    if (x == 1) {
        var search_text = navbar__search.value;
        setTimeout(() => { window.location = "search.php?st=" + search_text }, 500);
    } else if (x == 2) {
        var category_text = category;
        setTimeout(() => { window.location = "search.php?category=" + category_text }, 500);
    }
}
function searchSelectColor(cid) {
    document.getElementById(cid).classList.toggle("productview__container-details_color-selector_container-selected");
}
function advancedSearch() {
    document.getElementById("navbar").style.filter = "blur(5px)";
    document.getElementById("search__container-input").style.filter = "blur(5px)";
    document.getElementById("index__c2").style.filter = "blur(5px)";
    document.getElementById("footer").style.filter = "blur(5px)";
    document.getElementById("search__container-input_select").style.opacity = "100%";
    document.getElementById("search__container-input_select").style.pointerEvents = "fill";

}
function closeAdvancedSearch() {
    document.getElementById("navbar").style.filter = "blur(0)";
    document.getElementById("search__container-input").style.filter = "blur(0)";
    document.getElementById("index__c2").style.filter = "blur(0)";
    document.getElementById("footer").style.filter = "blur(0)";
    document.getElementById("search__container-input_select").style.opacity = "0%";
    document.getElementById("search__container-input_select").style.pointerEvents = "none";
}

var profile_personal = document.getElementById("profile__container-2_personal");
var profile_shipping1 = document.getElementById("profile__container-2_shipping1");
var profile_payment = document.getElementById("profile__container-2_payment");

var selctor_personal = document.getElementById("profile__container-1_selector-personal");
var selctor_shipping1 = document.getElementById("profile__container-1_selector-shipping1");
var selctor_payment = document.getElementById("profile__container-1_selector-payment");

function personalDetails() {
    loadingScreen();
    setTimeout(() => {
        loadingScreenClose();

        profile_personal.classList.add("profile__container-2_show");
        profile_shipping1.classList.remove("profile__container-2_show");
        profile_payment.classList.remove("profile__container-2_show");

        selctor_personal.classList.add("profile__container-1_selector-label_selected");
        selctor_shipping1.classList.remove("profile__container-1_selector-label_selected");
        selctor_payment.classList.remove("profile__container-1_selector-label_selected");

    }, 500);
}
function shippingDetails1() {
    loadingScreen();
    setTimeout(() => {
        loadingScreenClose();

        profile_personal.classList.remove("profile__container-2_show");
        profile_shipping1.classList.add("profile__container-2_show");
        profile_payment.classList.remove("profile__container-2_show");

        selctor_personal.classList.remove("profile__container-1_selector-label_selected");
        selctor_shipping1.classList.add("profile__container-1_selector-label_selected");
        selctor_payment.classList.remove("profile__container-1_selector-label_selected");

    }, 500);
}

function paymentDetails() {
    loadingScreen();
    setTimeout(() => {
        loadingScreenClose();

        profile_personal.classList.remove("profile__container-2_show");
        profile_shipping1.classList.remove("profile__container-2_show");
        profile_payment.classList.add("profile__container-2_show");

        selctor_personal.classList.remove("profile__container-1_selector-label_selected");
        selctor_shipping1.classList.remove("profile__container-1_selector-label_selected");
        selctor_payment.classList.add("profile__container-1_selector-label_selected");

    }, 500);
}

function cartItemSelect(stock_id) {
    var select = document.getElementById("cart_select_" + stock_id).checked;

    var f = new FormData();

    f.append("select", select);
    f.append("stock_id", stock_id);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t !== "success") {
                document.getElementById("addtocart_container").style.pointerEvents = "all";
                document.getElementById("addtocart_container_2").style.width = "100vw";
                document.getElementById("addtocart_container_p2").innerHTML = "something is wrong";
                addtocartScreenClose();
                setTimeout(() => { loadingBlackScreen(); }, 2500);
                setTimeout(() => { window.location.reload(); }, 3500);


            } else {

                cartSubtotalRefresh();
            }
        }
    }

    r.open("POST", "selectCartItemsProcess.php", true);
    r.send(f);
}
function cartItemSelectNone() {

    document.getElementById("addtocart_container").style.pointerEvents = "all";
    document.getElementById("addtocart_container_2").style.width = "100vw";
    document.getElementById("addtocart_container_p2").innerHTML = "set the quantity first";
    addtocartScreenClose();


}

cart_subtotal = " ";

function cartSubtotalRefresh() {
    var f = new FormData();

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;

            cart_subtotal = t;

            if (t > 0) {

                document.getElementById("cart_subtotal").innerHTML = "$" + t;

            } else {

                document.getElementById("cart_subtotal").innerHTML = "-";

            }

            cartTotalRefresh();
        }
    }

    r.open("POST", "cartSubtotal.php", true);
    r.send(f);
}

function cartTotalRefresh() {
    var f = new FormData();

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;

            document.getElementById("cart_total").innerHTML = t;
        }
    }

    r.open("POST", "cartTotal.php", true);
    r.send(f);
}

function showUpdateCartItem(stock_id, qty_s, qty_m, qty_l, size_s_qty, size_m_qty, size_l_qty) {

    document.getElementById("cart_edit").style.pointerEvents = "all";
    setTimeout(() => { document.getElementById("cart_edit_container").style.opacity = "100%"; }, 500);
    document.getElementById("cart_edit_screen").style.width = "100%";

    document.getElementById("qty_s").value = qty_s;
    document.getElementById("qty_s").setAttribute("onkeypress", "qtycheck1(size=1, max=" + size_s_qty + ");");
    document.getElementById("qty_s_des").innerHTML = "only " + size_s_qty + " left in stock";
    document.getElementById("qty_m").value = qty_m;
    document.getElementById("qty_m").setAttribute("onkeypress", "qtycheck1(size=2, max=" + size_m_qty + ");");
    document.getElementById("qty_m_des").innerHTML = "only " + size_m_qty + " left in stock";
    document.getElementById("qty_l").value = qty_l;
    document.getElementById("qty_l").setAttribute("onkeypress", "qtycheck1(size=3, max=" + size_l_qty + ");");
    document.getElementById("qty_l_des").innerHTML = "only " + size_l_qty + " left in stock";
    document.getElementById("cart_item_edit_button").setAttribute("onclick", "updateCartItem(" + stock_id + ");")
}
function qtycheck1(size, max) {

    setTimeout(() => {
        if (size == 1) {
            if (i_qty_s.value > max) {
                i_qty_s.value = max;
            } else if (i_qty_s.value < 0) {
                i_qty_s.value = 0;
            }
        }
        if (size == 2) {
            if (i_qty_m.value > max) {
                i_qty_m.value = max;
            } else if (i_qty_m.value < 0) {
                i_qty_m.value = 0;
            }
        }
        if (size == 3) {
            if (i_qty_l.value > max) {
                i_qty_l.value = max;
            } else if (i_qty_l.value < 0) {
                i_qty_l.value = 0;
            }
        }

    }, 100);
}

function updateCartItem(stock_id) {
    loadingBlackScreen();

    var qty_s = document.getElementById("qty_s");
    var qty_m = document.getElementById("qty_m");
    var qty_l = document.getElementById("qty_l");

    var f = new FormData();

    f.append("stock_id", stock_id);
    f.append("qty_s", qty_s.value);
    f.append("qty_m", qty_m.value);
    f.append("qty_l", qty_l.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                setTimeout(() => { window.location.reload(); }, 500);
            } else {
                loadingBlackScreenClose();
                document.getElementById("addtocart_container_p2").innerHTML = "something is wrong";
                addtocartScreenClose();

                document.getElementById("cart_edit").style.pointerEvents = "none";
                document.getElementById("cart_edit_container").style.opacity = "0%";
                setTimeout(() => { document.getElementById("cart_edit_screen").style.width = "0%"; }, 2500);

            }
        }
    }

    r.open("POST", "editCartItemsProcess.php", true);
    r.send(f);

}

function deleteCartItem(stock_id) {
    var f = new FormData();

    f.append("stock_id", stock_id);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                document.getElementById("cart_card_" + stock_id).classList.add("cart__c1-products_card-hide");
                setTimeout(() => { document.getElementById("cart_card_" + stock_id).style.display = "none"; }, 500);
                cartSubtotalRefresh();
            } else {
                setTimeout(() => { document.getElementById("addtocart_container_2").style.width = "100vw"; }, 700);
                document.getElementById("addtocart_container_p2").innerHTML = "something is wrong";
                addtocartScreenClose();
            }
        }
    }
    r.open("POST", "deleteCartItemsProcess.php", true);
    r.send(f);
}

function checkoutProcess(subtotal) {
    if ((subtotal > 0 && cart_subtotal == " ") || cart_subtotal > 0) {

        loadingScreen();
        setTimeout(() => { document.getElementById("loading_container_p").style.opacity = "0%";},500);

        var f = new FormData();
        var r = new XMLHttpRequest();
        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;
                var payment = JSON.parse(t);
                setTimeout(() => { checkoutPayment(payment);}, 1000);
            }
        }

        r.open("POST", "paymentProcess.php", true);
        r.send(f);


    } else {
        loadingScreenClose();
        document.getElementById("cart_edit").style.pointerEvents = "all";
        setTimeout(() => { document.getElementById("cart_edit").style.pointerEvents = "none"; }, 2500);
        setTimeout(() => { document.getElementById("addtocart_container_2").style.width = "100vw"; }, 700);
        document.getElementById("addtocart_container_p2").innerHTML = "select items to checkout";
        addtocartScreenClose();
    }

}

function checkoutPayment(payment) {
    // Payment completed. It can be a successful failure.
    payhere.onCompleted = function onCompleted(order_id) {
        // console.log("Payment completed. Order ID:" + order_id);

        var f = new FormData();
        f.append("payment", JSON.stringify(payment));
        var r = new XMLHttpRequest();
        r.onreadystatechange = function () {
            if (r.readyState == 4 && r.status == 200) {
                var t = r.responseText;     

                if (t == "success") {
                    loadingBlackScreen();
                    setTimeout(() => { window.location = "invoice.php?order_id=" + order_id }, 700);
                } else {
                    loadingScreenClose();
                    document.getElementById("cart_edit").style.pointerEvents = "all";
                    document.getElementById("addtocart_container_2").style.width = "100vw";
                    document.getElementById("addtocart_container_p2").innerHTML = "something is wrong <br> error:"+t;
                    addtocartScreenClose();
                }
            }
        }

        r.open("POST", "checkoutPaymentComplete.php", true);
        r.send(f);

        // Note: validate the payment and show success or failure page to the customer
    };

    // Payment window closed
    payhere.onDismissed = function onDismissed() {
        // Note: Prompt user to pay again or show an error page
        // console.log("Payment dismissed");
        loadingScreenClose();

    };

    // Error occurred
    payhere.onError = function onError(error) {
        // Note: show an error page
        // console.log("Error:" + error);
        loadingScreenClose();
        document.getElementById("cart_edit").style.pointerEvents = "all";
        document.getElementById("addtocart_container_2").style.width = "100vw";
        document.getElementById("addtocart_container_p2").innerHTML = "something is wrong <br> error:"+error;
        addtocartScreenClose();
    };


    // Show the payhere.js popup, when "PayHere Pay" is clicked
    // document.getElementById('payhere-payment').onclick = function (e) {
    payhere.startPayment(payment);
    // };
}