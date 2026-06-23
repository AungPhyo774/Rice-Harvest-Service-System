<?php 
require_once "db.php";
$con=Database::getConnection();
if($_SERVER["REQUEST_METHOD"]=="GET")
{
    $email=$_GET["email"];
    $sql="DELETE FROM driver WHERE email='$email'";
    $result=$con->query($sql);
    if($result)
    {
        header("Location: /project/new_driver_request.php");
        exit();
    }
}
?>