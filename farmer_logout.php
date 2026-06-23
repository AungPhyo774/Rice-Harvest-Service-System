<?php 
session_start();
session_unset();
session_destroy();
header("Location: /project/farmer_login.php");
?>