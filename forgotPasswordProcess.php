<?php

session_start();

require "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";


use PHPMailer\PHPMailer\PHPMailer;

$email = $_POST["email"];

$verification_code = rand(111111, 999999);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("email_is_not_valid");
} else {
    $rs = Database::search("SELECT* FROM `user` WHERE `email`='" . $email . "'");
    $n = $rs->num_rows;

    if ($n == 1) {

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
            echo ("failed");
        } else {
            Database::iud("UPDATE `user` SET `verification_code` = '" . $verification_code . "' WHERE `email`= '" . $email . "' ");
            echo ("success");
        }
    } else {
        echo ("wrong");
    }
}
