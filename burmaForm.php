<?php 
require_once "burmaDB.php";
$con=Database::getConnection();
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $name=$_POST["text"];
    $sql="INSERT INTO mytable (myanmar_text) values ('$name')";
    $result=$con->query($sql);
    if($result)
    {
         echo "သိမ်းဆည်းပြီးပါပြီ! ";
    }
    else{
        echo "not successful";
    }
}
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <title>Myanmar Language Form</title>
</head>
<body>
    <h2>မြန်မာစာရိုက်ထည့်ပါ / Enter Myanmar Text</h2>
    <form method="post">
        <textarea name="text" rows="5" cols="50" placeholder="မြန်မာစာ..."></textarea>
        <br><br>
        <button type="submit">သိမ်းဆည်းပါ / Save</button>
    </form>
  <a href="view_burma.php">look</a>
</body>
</html>
