<?php
require 'header_nav.php';
$totalprice=$_POST["totalprice"];
$deliverytime=$_POST["deliverytime"];
$appsid=$_POST["appsid"];

echo $totalprice."<br/>";
echo $deliverytime."<br/>";
echo $appsid."<br/>";

 
$query = "INSERT INTO search VALUES ('', " . $totalprice . ", '" . $deliverytime . "', '" . $appsid . "')";
    
    $query_run = mysqli_query($con, $query);

    if($appsid=="Hungerstation"){
        header("Location: https://hungerstation.com/sa-ar");

    }else{
        header("Location: https://food.noon.com/saudi-ar/");
    }

    unset($_SESSION['basket']);
?>