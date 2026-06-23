<?php 
require "db.php";
$con=Database::getConnection();
if($_SERVER["REQUEST_METHOD"]=="GET")
{
    $email=$_GET["email"];
    $sql="delete from farmer where email='$email'";
    $result=$con->query($sql);
    if($result)
    {
        header("Location: /project/new_farmer_request.php");
        exit();
    }
}
?>