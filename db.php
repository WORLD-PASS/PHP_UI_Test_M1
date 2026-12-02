<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_db";
session_start();
$conn =new mysqli($servername,$username,$password,$dbname,3307);

if(!$conn){
    ECHO "DIDN'T CONNECTED";
}
else {
    echo "connected";
}


?>