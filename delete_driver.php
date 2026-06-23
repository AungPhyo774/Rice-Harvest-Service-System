<?php 
require_once "db.php";
$con=Database::getConnection();
if($_SERVER["REQUEST_METHOD"]=="GET")
{
$email=$_GET["id"];


    $sql="DELETE FROM driver WHERE email='$email'";
    $result=$con->query($sql);
    if($result)
    {
        header("Location: /project/manage_driver.php");
        exit();
    }
}

?>