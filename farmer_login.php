<?php 
session_start();
require_once "db.php";
$con=Database::getConnection();
$error_message=$result="";
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $email=$_POST["email"];
    $password=$_POST["password"];
    if(empty($email)||empty($password))
    {
        $error_message="All fields are required.";
    }
    else{
        $sql="SELECT * FROM farmer WHERE email='$email' and password='$password'";
        $result=$con->query($sql);
        
        if($row=$result->fetch_assoc())
        {
            $sql="SELECT * FROM farmer WHERE email='$email' and password='$password' and status=1";
            $result=$con->query($sql);
            if($row=$result->fetch_assoc())
            {
                $_SESSION["farmer_email"]=true;
                $_SESSION["farmer_email"]=$row["email"];
                $_SESSION["farmer_name"]=$row["farmer_name"];
                header("Location: /project/farmer_home.php");
                exit();
            }
            else{
                $error_message="Your account is not yet accepted by the administrator. Please wait a moment.";
            }
        }
        else{
            $error_message="Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: rgb(133, 177, 222);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
            background-image: url("photo3.jpg");
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }
        .login-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2, h4 {
            text-align: center;
        }
        .error-message {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-control {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Farmer Login</h2>
        <?php if (isset($error_message)) : ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label for="email" class="form-label">အီးမေးလ်</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">စကားဝှက်</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="d-grid gap-2">
                <input type="submit" value="Submit" class="btn btn-primary btn-block">
                <input type="reset" value="Cancel" class="btn btn-secondary btn-block">
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (optional, for interactive components like modals, tooltips, etc.) -->

    
    <!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
