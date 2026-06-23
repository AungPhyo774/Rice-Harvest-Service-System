<?php 
session_start();
session_unset();
session_destroy();
header("Location: /project/driver_login.php");
exit();
?>