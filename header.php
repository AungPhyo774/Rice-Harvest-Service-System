<?php
session_start();

// Define session time limit (30 minutes)
$time_limit = 72*60 * 60;

// Redirect if email session is not set
if (!isset($_SESSION["email"]) || empty($_SESSION["email"])) {
    //header("Location: /project/reaper_login.php");
    exit();
}

// Initialize session start time if not set
if (!isset($_SESSION["start_time"])) {
    $_SESSION["start_time"] = time();
}

// Calculate elapsed time
$elapsedTime = time() - $_SESSION["start_time"];

// Redirect if session expired
if ($elapsedTime > $time_limit) {
    session_unset();
    session_destroy();
   // header("Location: /project/reaper_login.php");
    exit();
}

// Calculate remaining time
$remainingTime = $time_limit - $elapsedTime;
$hours = floor($remainingTime / 3600);
$minutes = floor(($remainingTime % 3600) / 60);
$seconds = $remainingTime % 60;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #ddd;
            padding: 10px 20px;
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #5f6368;
        }
        .nav-link {
            color: #5f6368 !important;
            font-size: 16px;
            margin: 0 10px;
        }
        .nav-link:hover {
            color: #202124 !important;
        }
        .logout-btn {
            border: none;
            cursor: pointer;
            font-size: 16px;
            background: none;
        }
        .dropdown {
            margin-left: 10px; /* To give some space between the link and the dropdown */
        }
        .remaining-time {
            font-size: 16px;
            color: #5f6368;
            margin-left: 15px;
        }
    </style>
</head>
<body>

<!-- Google-style Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-box"></i>စပါးရိတ်သိမ်းခြင်း ဝန်ဆောင်မှုစနစ်</a>
        
        <!-- Navbar Links -->
        <div class="collapse navbar-collapse justify-content-center">
            <ul class="navbar-nav">
            <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-plus"></i> လက်ခံသည်</a>
    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
        <li><a class="dropdown-item" href="/project/new_driver_request.php"><i class="bi bi-person-plus"></i>ကားသမား အဖွဲ့ဝင်တောင်းဆိုမှု</a></li>
        <li><a class="dropdown-item" href="/project/new_farmer_request.php"><i class="bi bi-person-plus"></i>လယ်သမား အဖွဲ့ဝင်တောင်းဆိုမှု</a></li>
        <li class="nav-item">
            <a class="nav-link" href="/project/look_farmer_request.php">
                <i class="bi bi-eye"></i>စပါးရိတ်သိမ်းရန်တောင်းဆိုမှုများ
            </a>
        </li>
       
    </ul>
</li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="manageFarmerDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-gear"></i> စီမံခန့်ခွဲမှု
    </a>
    <ul class="dropdown-menu" aria-labelledby="manageFarmerDropdown">
        <li><a class="dropdown-item" href="/project/manage_driver.php">ကားသမား စီမံခန့်ခွဲမှု</a></li>
        <li><a class="dropdown-item" href="/project/manage_farmer.php">လယ်သမား စီမံခန့်ခွဲမှု</a></li>
        <!-- Add more links as needed -->
    </ul>
</li>

                
                <!-- Fill Cost Dropdown near Look Farmer Request -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="fillCostDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        ကုန်ကျစရိတ်ထည့်သွင်းပါ
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="fillCostDropdown">
                        <li><a class="dropdown-item" href="fill_petrol_cost.php">ဓာတ်ဆီ</a></li>
                        <li><a class="dropdown-item" href="fill_equipment_cost.php">စက်ပစ္စည်း</a></li>
                        <li><a class="dropdown-item" href="fill_general_cost.php">အထွေထွေ</a></li>
                     </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="control" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        ထိန်းချုပ်မှု
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="fillCostDropdown">
                        
                        <li><a class="dropdown-item" href="fill_payment.php">ပေးချေမှုစစ်ဆေးခြင်း</a></li>
                        <li><a class="dropdown-item" href="season.php">ရှုံး/မြတ်တွက်ချက်ခြင်း</a></li>
                        <li><a class="dropdown-item" href="change_price.php">ဈေးနှုန်ပြောင်းလဲခြင်း</a></li>
                        <li><a class="dropdown-item" href="change_acre.php">ရိတ်ပေးနိုင်သောဧက ပြောင်းလဲခြင်း</a></li>
                     </ul>
                </li>
            </ul>
        </div>

        <!-- User Info & Remaining Time & Logout -->
        <div class="d-flex align-items-center">
            <?php if (isset($_SESSION["email"]) && isset($_SESSION["name"])): ?>
                <span class="me-3">ကြိုဆိုပါတယ် <?php echo $_SESSION["name"]; ?></span>
                <span class="remaining-time">
                    ကျန်ရှိချိန် <span id="countdown"><?php 
                    echo $hours . "h " . $minutes . "m " . $seconds . "s"; ?></span>
                </span>
                <a href="/project/reaper_login.php" class="btn btn-outline-dark ms-3" id="logout-btn">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Countdown Timer Script -->
<script>
    let remainingTime = <?php echo $remainingTime; ?>;
    let countdownElement = document.getElementById('countdown');
    let logoutButton = document.getElementById('logout-btn');

    // Update the countdown every second
    let countdownInterval = setInterval(function() {
        remainingTime--;
        
        // Calculate hours, minutes, and seconds
        let hours = Math.floor(remainingTime / 3600);
        let minutes = Math.floor((remainingTime % 3600) / 60);
        let seconds = remainingTime % 60;

        // Update the countdown text
        countdownElement.textContent = hours + "h " + minutes + "m " + seconds + "s";

        // If time is out, redirect to the login page
        if (remainingTime <= 0) {
            clearInterval(countdownInterval); // Stop the countdown
            window.location.href = '/project/reaper_login.php'; // Redirect to login page
        }
    }, 1000); // Update every second
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
