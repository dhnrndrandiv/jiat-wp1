<?php

session_start();

require "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";


use PHPMailer\PHPMailer\PHPMailer;

$fname = $_POST["fname"];
$lname = $_POST["lname"];

$email = $_POST["email"];
$password = $_POST["password"];

$gender = $_POST["gender"];
$bday = $_POST["bday"];

$rememberme = $_POST["rememberme"];

$verification_code = rand(111111, 999999);

$d = new DateTime();
$tz = new DateTimeZone("Asia/Colombo");
$d->setTimezone($tz);
$reg_date = $d->format('Y/m/d h:i:s');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("email_is_not_valid");
} else {

    $rs = Database::search("SELECT* FROM `user` WHERE `email`='" . $email . "'");
    $n = $rs->num_rows;

    if ($n == 1) {
        echo ("email_already_exist");
    } else {

        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = getenv('SMTP_USER') ?: 'your-email@example.com';
        $mail->Password = getenv('SMTP_PASS') ?: 'your-app-password';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom(getenv('SMTP_USER') ?: 'your-email@example.com', 'Your Verification Code');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your GAP verification code';
        $bodyContent = '<p>Your verification code is <b> ' . $verification_code . '</b></p>';
        $mail->Body = $bodyContent;

        if (!$mail->send()) {
            echo ("Verification Code Sending Failed. Try again later");
        } else {

            Database::iud("INSERT INTO 
        `user`(`email`,`fname`,`lname`,`password`,`birthday`,`gender_id`,`verification_code`,`account_status_id`,`reg_date`) 
        VALUES ('" . $email . "','" . $fname . "','" . $lname . "','" . $password . "','" . $bday . "','" . $gender . "','" . $verification_code . "' ,'2','" . $reg_date . "')");

            echo ("success");
        }
    }
}
