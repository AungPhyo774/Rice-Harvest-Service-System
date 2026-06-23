<?php 
session_start();

if(!$_SESSION["farmer_email"]&&$_SESSION["farmer_email"]!==true)
{
    header("Location: /project/farmer_login.php");
    exit();
}
$email=$_SESSION["farmer_email"];
require_once "db.php";
$conn = Database::getConnection();
$currentDate = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime($currentDate . ' +1 day'));
echo $currentDate;
// Create the query to delete records
$sql = "DELETE FROM farmer_message 
        WHERE accept_status = 1     AND email='$email'
        AND DATE_ADD(date, INTERVAL 1 DAY) < '$tomorrow'";

$result=$conn->query($sql);
$currentDate = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime($currentDate . ' +1 day'));
$sql = "DELETE FROM farmer_message 
        WHERE accept_status = 0   AND email='$email'
        AND DATE_ADD(reject_date,INTERVAL 1 DAY) < '$tomorrow'";

$result=$conn->query($sql);

$currentDate = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime($currentDate . ' +1 day'));
$sql="DELETE FROM driver_car WHERE DATE_ADD(date,INTERVAL 1 DAY) < '$tomorrow'";
$result=$conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .navbar {
            background-color: #4CAF50;
            padding: 10px;
            height: 100vh;
            width: 180px; /* Reduced sidebar width */
            position: fixed;
            left: 0;
            top: 0;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px;
            display: block;
            margin: 5px 0;
            font-size: 16px; /* Smaller font size */
        }
        .navbar a:hover {
            background-color: #45a049;
        }
        .navbar i {
            font-size: 18px; /* Adjusted icon size */
            margin-right: 10px;
        }
        .content {
            margin-left: 200px; /* Adjusted content margin */
            padding: 20px;
        }
        .welcome {
            margin-top: 20px;
            font-size: 24px;
            color: #333;
        }
        .logout {
            color: #d9534f;
        }
        .logout:hover {
            text-decoration: underline;
        }
        h4 {
            font-size: 18px;
            color: #555;
        }
        /* Shaking animation */
        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }
        .shake {
            animation: shake 0.5s ease-in-out infinite;
        }
        /* Bell Icon Styling */
        .bell-container {
            position: fixed; /* Fix the bell icon */
            top: 20px;  /* Distance from the top */
            right: 20px; /* Distance from the right */
            z-index: 9999; /* Ensure the bell is on top of other elements */
        }

        .bell-icon {
            font-size: 30px;
            color:rgb(255, 0, 0); /* Visible yellow color */
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2 style="font-size: 20px; text-align: center;"><a href="/project/farmer_home.php">လယ်သမား</a></h2>

        <a href="/project/farmer_request.php"><i class="fas fa-cogs"></i> စပါးရိတ်သိမ်း&nbsp;&nbsp; မှုတောင်းဆိုရန်</a>

        <a href="/project/show_payment_farmer.php" class="fas fa-cogs"> ငွေပေးချေမှု ကြည့်မည်</a>
        <a href="/project/farmer_change_password.php" class="fas fa-cogs">စကားဝှက် ပြောင်းလဲမည် </a>
        
        <a href="/project/farmer_logout.php" class="logout">Logout <i class="fas fa-sign-out-alt"></i></a>
    </div>

    <!-- Bell Icon that links to farmer_noti.php and shakes if status is 1 -->
    <div class="bell-container">
        <a href="/project/farmer_noti.php?id=<?php echo $email; ?>">
            <i id="bell-icon" class="fas fa-bell bell-icon"></i>
        </a>
    </div>

    <div class="content">
        <div class="welcome">
            <h2>ကြိုဆိုပါတယ် <?php echo $_SESSION["farmer_name"]; ?></h2>
        </div>
    </div>