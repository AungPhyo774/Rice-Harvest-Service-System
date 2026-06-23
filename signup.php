<?php 
$message=$email="";
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $name=$_POST["name"];
    $email=$_POST["email"];
    $password1=$_POST["password1"];
    $password2=$_POST["password2"];
    
    if($password1!==$password2)
    {
        $message="both password must be same";
    }
    else{
        $Testemail="kyaw@gmail.com";
        if($email==$Testemail)
        {
            $message="your email is alreay existed in our system";
        }
        else{
            $message="you successfully registerated in our system";
        }
    }

}
?>
<h2><?php if(isset($message)){echo $message;}?></h2>
<form method="post">
    အမည် <input type="text" name="name" required><br><br>
    အီးမေးလ်<input type="email" name="email" required><br><br>
    စကားဝှက်<input type="password1" name="password1" required ><br><br>
    စကားဝှက်အတည်ပြုပါ<input type="password2" name="password2" required ><br><br>
    <input type="submit" value="Signup">
</form>