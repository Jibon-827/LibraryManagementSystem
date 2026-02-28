<?php

if(session_status() == PHP_SESSION_NONE){

    session_start();
}
$servername = "localhost";
$username = "root";
$password = "";
$database = "LMS"; 

$conn = new mysqli($servername, $username, $password, $database);

//setting character set for encoding

$conn-> set_charset("utf8mb4");

if($conn->connect_error){
    die("Connection failed".$conn->connect_error);
}else{
    echo"Connected Successfully.";
}
?>