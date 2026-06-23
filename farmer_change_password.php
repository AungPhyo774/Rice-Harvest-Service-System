<?php 
include "farmer_header.php";

if (!isset($_SESSION["farmer_email"]) && $_SESSION["farmer_email"] !== true) {
    header("Location: /project/farmer_login.php");
    exit();
}

$original=$changed=$current=$new=$confirm=$message="";
$email=$_SESSION["farmer_email"];
$sql="select * from farmer where email='$email'";
$result=$conn->query($sql);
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
$message="စကားဝှက် မှားနေပါသည်။";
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
  $result=$conn->query($sql);
  if($result)
  {
   $message="စကားဝှက် အောင်မြင်စွာ ပြောင်းလဲ ပြီးပါပြီ။";
  }
}
}

?>
<div class="content">
    <div class="container mt-4" style="max-width: 500px; padding: 15px;">
        <div class="form-container" style="margin-top: -10px;">
            <h3>စကားဝှက် ပြောင်းလဲမည်</h3>
            <form method="post">
                <!-- Current Password -->
                <div class="form-group">
                    <label for="current_password">ယခုစကားဝှက်</label>
                    <div class="input-group icon-input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" id="current_password" name="current_password" class="form-control" placeholder="ယခုစကားဝှက်" required>
                    </div>
                </div>

                <!-- New Password -->
                <div class="form-group">
                    <label for="new_password">စကားဝှက်အသစ်</label>
                    <div class="input-group icon-input-group">
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                        <input type="password" id="new_password" name="new_password" class="form-control" placeholder="စကားဝှက်အသစ်" required>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="confirm_password">အတည်ပြုစကားဝှက်</label>
                    <div class="input-group icon-input-group">
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="အတည်ပြုစကားဝှက်" required>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-custom">ပြောင်းလဲမည်</button>
            </form>
        </div>
    </div>
</div>

<style>
    body{
        background-image:url("photo20.jpg");
        background-repeat:no-repeat;
        background-size:cover;
        background-position:center;
    }
    .content {
        margin-left: 200px; /* Adjusting the content margin to fit the sidebar */
        padding: 30px;
    }
    .container {
        max-width: 500px; /* Reduced width of the container */
        padding: 15px; /* Reduced padding */
        margin-top: 20px; /* Move it slightly up */
    }
    .form-container {
        background-color: #fff;
        padding: 20px; /* Reduced padding */
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-top: -10px; /* Move the form container slightly up */
    }
    .form-container h3 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    .form-control {
        border-radius: 20px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .btn-custom {
        background-color: #4CAF50;
        color: white;
        width: 100%;
        border-radius: 20px;
        padding: 10px;
        font-size: 16px;
    }
    .btn-custom:hover {
        background-color: #45a049;
    }
    .icon-input-group .input-group-text {
        background-color: #f4f4f4;
    }
</style>


