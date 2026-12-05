<?php

session_start();

require "connection.php";

$email= $_POST["email"];
$verify= $_POST["verify"];

$verification_code=Database::search("SELECT * FROM `user` WHERE `email` = '" . $email. "' ")->fetch_assoc()['verification_code'];

if($verification_code==$verify){
    Database::iud("UPDATE `user` SET `account_status_id` = 1 WHERE `email` = '" . $email."' ");
    echo "verified";
}else{
    echo "not_verified";
}

?>