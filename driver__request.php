<?php 
require_once "db.php";
session_start();
if (!isset($_SESSION["driver_email"]) && $_SESSION["driver_email"] !== true) {
    header("Location: /project/driver_login.php");
    exit();
}
$con = Database::getConnection();
$message = "";
$email = $_SESSION["driver_email"];
$name = $_SESSION["driver_name"];
$phone = $_SESSION["driver_phone"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $date = trim($_POST["date"]);
    $basket = trim($_POST["basket"]);

    $sql = "INSERT INTO driver_car(name, email, phone, date, no_basket) VALUES ('$name', '$email', '$phone', '$date', '$basket')";
    $result = $con->query($sql);
    if ($result) {
        $message = "Successfully requested!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Car Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
        }
        .navbar {
            background-color: #343a40;
        }
        .navbar-brand {
            color: white;
            font-weight: bold;
        }
        .nav-item span {
            color: white;
            font-weight: bold;
        }
        .btn-logout {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .btn-logout:hover {
            background-color: #c82333;
        }
        .container {
            max-width: 550px;
            margin: 100px auto;
        }
        .form-container {
            background-color: #fff;
            padding: 60px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
    
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid d-flex justify-content-between">
        <!-- Left: Dashboard Title -->
        <a class="navbar-brand" href="#"><i class="fas fa-truck"></i> ကားသမား၏ပင်မ စာမျက်နှာ</a>

        <!-- Center: Session Name -->
        <div class="text-white" id="name">
        ကြိုဆိုပါတယ် <i class="fas fa-user"> </i> <?php echo htmlspecialchars($name); ?>
        </div>
        <div class="text-white" id="name">
        <i class="fas fa-user"><a href="/project/driver_change_password.php"> စကားဝှက် ပြောင်းမည်</a>  </i>
        </div>
        <!-- Right: Logout Button -->
        <a href="driver_logout.php" class="btn btn-outline-light">Logout</a>
    </div>
</nav>



<div class="container">
    <div class="form-container">
        <h2 class="text-center text-success"><i class="fas fa-truck"></i> ကားသမားမှ ဝင်ခွင့်တောင်းခံခြင်း</h2>
        
        <?php if(isset($message) && $message != ""): ?>
            <div class="alert alert-success text-center"> <?php echo $message; ?> </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="name" value="<?php echo $name; ?>">
            <input type="hidden" name="phone" value="<?php echo $phone; ?>">
            
            <div class="form-group mb-3">
                <label for="date">ရက်စွဲ <i class="fas fa-calendar-alt"></i></label>
                <input type="date" class="form-control" name="date" id="date" required>
            </div>

            <div class="form-group mb-3">
                <label for="basket">ကား၏ ဝင်ဆံ့နိုင်မှု ပမာန(တင်း) <i class="fas fa-box"></i></label>
                <select name="basket" id="basket" class="form-control" required>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="200">200</option>
                    <option value="300">300</option>
                    <option value="400">400</option>
                    <option value="500">500</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <input type="submit" class="btn btn-success" value="တောင်းခံသည်">
                <input type="reset" class="btn btn-secondary" value="ဖျက်သိမ်းသည်">
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
