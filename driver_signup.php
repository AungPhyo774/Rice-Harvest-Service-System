<?php 
require_once "db.php";
$con=Database::getConnection();
$message="";
if($_SERVER["REQUEST_METHOD"]=="POST")
{
  $name=$_POST["name"];
  $email=$_POST["email"];
  $phone=$_POST["phone"];
  $address=$_POST["address"];
  $password=$_POST["password"];
  if(!empty($name)&&!empty($email)&&!empty($phone)&&!empty($password)&&!empty($address))
  {
    $check="SELECT * FROM driver WHERE email='$email' or phone='$phone' or password='$password'";
    $num=$con->query($check);
    if($row=$num->fetch_assoc())
    {
      $message="ဖုန်းနံပါတ်(သို့မဟုတ်)အီးမေးလ် မှာတည်ရှိနှင့် ပြီးပါပြီ။";
    }
    else
    {
    $sql="INSERT INTO driver(name,email,phone,address,password) VALUES('$name','$email','$phone','$address','$password')";
    $result=$con->query($sql);
    if($result)
    {
      $message="စပါးရိတ်သိမ်းသူသို့ အောင်မြင်စွာတောင်းဆိုမှု ပြုလုပ်ပြီးပါပြီ။";
    }}
  }
  else{
    $message="အားလုံးကို ဖြည့်သွင်းပေးပါ။";
  }


}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
            background-image:url("photo23.jpg");
            background-repeat:no-repeat;
            background-size:cover;
        }
        .container {
            max-width: 500px;
            margin-top: 8px;
            padding: 30px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius:10px;
           
        }
        h2 {
            text-align: center;
            color: #343a40;
        }
        .form-group label {
            font-weight: bold;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
            width: 100%;
            border: none;
            padding: 10px;
            font-size: 16px;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .form-footer {
            text-align: center;
            margin-top: 20px;
        }
        .form-footer a {
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Driver Sign Up</h2>
    <h5 class="text-center"><?php if(isset($message)){echo $message;}?></h5>

    <form method="post">
        <div class="form-group">
            <label for="name">အမည်</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">အီးမေးလ်</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="phone">ဖုန်နံပါတ်</label>
            <input type="text" class="form-control" id="phone" name="phone" required>
        </div>

        <div class="form-group">
            <label for="address">လိပ်စာ</label>
            <input type="text" class="form-control" id="address" name="address" required>
        </div>

        <div class="form-group">
            <label for="password">စကားဝှက်</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-custom">Sign Up</button>
        </div>

        <div class="form-group">
            <button type="reset" class="btn btn-secondary btn-block">Cancel</button>
        </div>
    </form>

    <div class="form-footer">
        <p>သင့်မှာအကောင့်တစ်ခုရှိပြီးပြီလား? <a href="/project/driver_login.php">Login here</a></p>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
