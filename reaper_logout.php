<?php 
session_start();
session_unset();
session_destroy();
header("reaper_login.php");
exit();
?>