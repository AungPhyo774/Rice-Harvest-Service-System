<?php 
session_start();
if (!isset($_SESSION["driver_email"]) && $_SESSION["driver_email"] !== true) {
    header("Location: /project/driver_login.php");
    exit();
}

require "db.php";
$con=Database::getConnection();
$original=$changed=$current=$new=$confirm=$message="";
$email=$_SESSION["driver_email"];
$sql="select * from driver where email='$email'";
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
$message="စကားဝှက် မှားနေပါတယ်";
}
elseif($new!=$confirm)
{
    $message="စကားဝှက်အသစ်နှင့် အတည်ပြုသော စကားဝှက်မှာ မကိုက်ညီပါ။";
}
elseif(strlen($new)<8)
{
    $message="စကားဝှက် အသစ်မှာ အနည်းဆုံး စကားလုံးအရေအတွက် (၈) လုံးဖြစ်ရပါမည်။";
}
else{
  $sql="update driver set password='$new' where email='$email'";
  $result=$con->query($sql);
  if($result)
  {
   header("Location: /project/driver__request.php");
    exit();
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