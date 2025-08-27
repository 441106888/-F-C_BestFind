<?php
$hostname="localhost";
$username="root";
$password="";
$databse="delivery";
$con = mysqli_connect($hostname,$username,$password,$databse);

if(!$con){
    die('Connection Failed'. mysqli_connect_error());
}

?>