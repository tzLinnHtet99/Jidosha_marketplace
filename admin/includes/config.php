
<?php

$serverName = "localhost";
$dBUsername = "root";
$dBPassword = "mysql";
$dBName = "ecommerce";

$conn = new mysqli($serverName,$dBUsername,$dBPassword,$dBName );

if(!$conn){
    die("Connection failed: ".$conn->connect_error());
}
?>