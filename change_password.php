<?php 
include "header.php";
require "db.php";
$con=Database::getConnection();
$original=$changed=$current=$new=$confirm=$message="";
$email=$_SESSION["email"];
$sql="select * from reaper";
$result=$con->query($sql);
if($row=$result->fetch_assoc())
{
$original=$row["password"];
}
if($_SERVER["REQUEST_METHOD"]=="POST")
{
$current=$_POST["current_password"];
$new=$_POST["new_password"];
$confirm=$_POST["confirm_password"];
if($current!=$original)
{
$message="Incorrect password";
}
elseif($new!=$confirm)
{
    $message="New password and Confirm password do not match";
}
elseif(strlen($new)<8)
{
    $message="the new password must be at least 8 character long";
}
else{
  $sql="update reaper set password='$new' where email='$email'";
  $result=$con->query($sql);
  if($result)
  {
    $message="password changed successfully";
  }
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2><?php if(isset($message)){echo $message;}?></h2>
    <form method="post">
    Current password:<input type="password" name="current_password" required><br>
    New password: <input type="password" name="new_password" required><br>
    Confirm password: <input type="password" name="confirm_password" required><br>
    <input type="submit" value="Change">
    </form>
</body>
</html>