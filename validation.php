<?php

function cleanInput($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validateEmail($email){
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone){
    return preg_match('/^[0-9]{10}$/',$phone);
}

function validatePassword($password){
    return strlen($password) >= 6;
}

?>