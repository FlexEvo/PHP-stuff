<?php

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = $_POST["username"];
    $pwd = $_POST["pwd"];

    require_once 'dbh.php';
    require_once 'signUp.php';

    $sign = new SignUp($username, $pwd);
    $sign ->signUpUser();
}