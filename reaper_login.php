<?php 
session_start();

require_once "db.php";
if(isset($_SESSION["email"]) && $_SESSION["email"]===true)
{
    header("location: /project/home.php");
    exit();
}
$con=Database::getConnection();
$error_message="";
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $email=$_POST["email"];
    $password=$_POST["password"];
    $sql="SELECT * FROM reaper WHERE email=? and password=?";
    $stat=$con->prepare($sql);
    $stat->bind_param("ss",$email,$password);
    $stat->execute();
    $result=$stat->get_result();
    if($row=$result->fetch_assoc())
    {
        $_SESSION["email"]=$row["email"];
        $_SESSION["name"]=$row["reaper_name"];
        $_SESSION["email"]=true;
        header("Location: /project/home.php");
        exit();
    }
    else {
        $error_message="Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reaper Login</title>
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
            background-image:url("photo21.jpg");
            background-repeat: no-repeat;
        
            background-size: cover;
        }
        .login-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2, h4 {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Reaper Login</h2>
        <h4 class="text-danger"><?php if(isset($error_message)){echo $error_message;}?></h4>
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
                <input type="submit" value="Login" class="btn btn-primary btn-block">
                <input type="reset" value="Cancel" class="btn btn-secondary btn-block">
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (optional, for interactive components like modals, tooltips, etc.) -->


    <!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
