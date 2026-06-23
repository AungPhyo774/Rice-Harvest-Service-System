<?php 
session_start();
require_once "db.php";
$message = "";
$con = Database::getConnection();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $sql = "SELECT * FROM driver WHERE email='$email' and password='$password'";
    $result = $con->query($sql);
    if ($row = $result->fetch_assoc()) {
        $sql = "SELECT * FROM driver WHERE email='$email' and password='$password' and status=1";
        $result = $con->query($sql);
        if ($row = $result->fetch_assoc()) {
            $_SESSION["driver_email"] = $row["email"];
            $_SESSION["driver_name"] = $row["name"];
            $_SESSION["driver_phone"] = $row["phone"];
            header("Location: /project/driver__request.php");
            exit();
        } else {
            $message = "The reaper hasn't accepted you yet.";
        }
    } else {
        $message = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image:url("photo19.jpg");
            background-repeat:no-repeat;
            background-position:center;
            background-size:cover;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .login-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .btn-primary, .btn-secondary {
            width: 48%;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Driver Login</h2>
        <?php if (!empty($message)) : ?>
            <div class="error-message"><?php echo $message; ?></div>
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
            <div class="d-flex justify-content-between">
                <input type="submit" value="Login" class="btn btn-primary">
                <input type="reset" value="Cancel" class="btn btn-secondary">
            </div>
        </form>
    </div>
    <!-- Bootstrap JS -->
   
</body>
</html>
