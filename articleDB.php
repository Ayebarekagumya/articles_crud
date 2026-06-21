<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$localhost="127.0.0.1";
$username="phpuser";
$password="1234";
$dbname="article";

$connection=mysqli_connect($localhost,$username,$password,$dbname);

if(!$connection){
    die("connection failed:" . mysqli_connect_error());
}
?>