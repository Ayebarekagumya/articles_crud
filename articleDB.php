<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$localhost="localhost";
$username="your username";
$password="your password";
$dbname="your db name";

$connection=mysqli_connect($localhost,$username,$password,$dbname);

if(!$connection){
    die("connection failed:" . mysqli_connect_error());
}
?>
