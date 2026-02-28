<?php
echo "<script> alert('Logout Successfull'); </script>";
session_start();



session_destroy();
header("Location: login.php");

?>