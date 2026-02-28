<?php
session_start();
unset($_SESSION["admin_log"]);
unset($_SESSION["logged"]);
session_destroy();
header("Location: login.php");

?>