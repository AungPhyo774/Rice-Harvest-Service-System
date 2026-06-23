<?php
session_start();

// Define session time limit (30 minutes)
$time_limit = 72*60 * 60;

// Redirect if email session is not set
if (!isset($_SESSION["email"]) || empty($_SESSION["email"])) {
    header("Location: /project/reaper_login.php");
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
    header("Location: /project/reaper_login.php");
    exit();
}

// Calculate remaining time
$remainingTime = $time_limit - $elapsedTime;
$hours = floor($remainingTime / 3600);
$minutes = floor(($remainingTime % 3600) / 60);
$seconds = $remainingTime % 60;

// Start output buffering to prevent "headers already sent" error
ob_start();

require "db.php";

$con = Database::getConnection();

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'pay') {
        $sql = "UPDATE farmer_request_accept SET payment_status = 1 WHERE request_id = '$id'";
    } elseif ($action == 'cancel_pay') {
        $sql = "UPDATE farmer_request_accept SET payment_status = 0 WHERE request_id = '$id'";
    } elseif ($action == 'reap') {
        $sql = "UPDATE farmer_request_accept SET reap_status = 1 WHERE request_id = '$id'";
    } elseif ($action == 'cancel_reap') {
        $sql = "UPDATE farmer_request_accept SET reap_status = 0 WHERE request_id = '$id'";
    }
    
    if (isset($sql)) {
        $con->query($sql);
        header("Location: fill_payment.php");
        exit();
    }
}
$sql = "SELECT * FROM farmer, farmer_request_accept WHERE farmer.email = farmer_request_accept.email ORDER BY farmer_request_accept.date, farmer_request_accept.request_id";
$result = $con->query($sql);

$todays_date = date("Y-m-d");
$todays_rows = [];
$future_rows = [];

// Separate today's rows and future rows
while ($row = $result->fetch_assoc()) {
    if ($row['date'] == $todays_date) {
        $todays_rows[] = $row;
    } else {
        $future_rows[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Requests</title>
   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <script>
        function confirmAction(url, message) {
            if (confirm(message)) {
                window.location.href = url;
            }
        }

        // Live search function
        function liveSearch() {
            let searchQuery = document.getElementById("searchInput").value;

            // Make an AJAX request to fetch data
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "search_farmer_requests.php?search=" + searchQuery, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    // Update the table with the search results
                    document.getElementById("farmerTableBody").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
    </script>
    <style>
          body {
            font-family: Arial, sans-serif;
            background-color:skyblue;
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
        .icon-large {
            font-size: 1.5rem;
        }
        .need-pay {
            color: red;
            font-weight: bold;
        }
        .need-reap {
            color: orange;
            font-weight: bold;
        }
        .tick-icon {
            color: green;
            font-size: 1.2rem;
        }
        .cross-icon {
            color: red;
            font-size: 1.2rem;
        }
        /* Fix the navbar at the top */
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background-color: white; /* Ensure it has a background */
    z-index: 1000; /* Keep it on top */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Optional shadow */
}

/* Fix the search bar below the navbar */
#searchContainer {
    position: fixed;
    top: 56px; /* Adjust according to navbar height */
    left: 0;
    width: 100%;
    background-color: white; /* Ensure it is visible */
    z-index: 999; /* Below navbar but above content */
    padding: 10px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Optional shadow */
}

/* Push main content down so it doesn't overlap */
.content {
    margin-top: 120px; /* Adjust based on navbar + search bar height */
}

    </style>
</head>
<body>

<!-- Google-style Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-box"></i>စပါးရိတ်သိမ်းခြင်း ဝင်ဆောင်မှုစနစ်</a>
        
        <!-- Navbar Links -->
        <div class="collapse navbar-collapse justify-content-center">
            <ul class="navbar-nav">
            <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-plus"></i> လက်ခံသည်</a>
    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
        <li><a class="dropdown-item" href="/project/new_driver_request.php"><i class="bi bi-person-plus"></i>&nbsp;ကားသမား အဖွဲ့ဝင်တောင်းဆိုမှု</a></li>
        <li><a class="dropdown-item" href="/project/new_farmer_request.php"><i class="bi bi-person-plus"></i>&nbsp;လယ်သမား အဖွဲ့ဝင်တောင်းဆိုမှု</a></li>
        <li class="nav-item">
                    <a class="nav-link" href="/project/look_farmer_request.php">
                        <i class="bi bi-eye"></i>&nbsp; လယ်သမား ကားငှားခြင်း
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

<!-- Search Bar -->
<!-- Search Bar (Wrap it in a div for styling) -->
    <div id="searchContainer">
    <div class="container">
    <br>
        <input type="text" id="searchInput" class="form-control" 
               placeholder="လယ်သမား၏ အချက်အလက် ရှာဖွေရန်" 
               onkeyup="liveSearch()">
    </div>
</div>

<br><br><br><br><br>
<!-- Table for Farmer Requests -->
<div class="container mt-4">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>အမည်</th>
                <th>အီးမေးလ်</th>
                <th>ဖုန်းနံပါတ်</th>
                <th>တည်နေရာ</th>
                <th>ဧက</th>
                <th>နေ့စွဲ</th>
                <th>ပမာန</th>
                <th width='125px'>ငွေပေးချေမှု</th>
                <th>ရိတ်သိမ်းခြင်း</th>
            </tr>
        </thead>
        <tbody id="farmerTableBody">
            <?php 
            if (!empty($todays_rows)) { 
                echo "<tr><td colspan='9' class='table-success text-center'><strong>Today</strong></td></tr>";
            }
            foreach ($todays_rows as $row) { ?>
                <tr>
                    <td><?php echo $row['farmer_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone_number']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><?php echo $row['acre']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['amount']; ?></td>
                    <td>
                        <?php if ($row['payment_status'] == 1) { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_pay', 'လယ်သမား၏ငွေပေးချေမှုမပြီးဆုံးသေးသည်မှာ သေချာပါသလား?')">
                                <span class="icon-large">✔️</span>
                            </a>
                        <?php } else { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=pay', 'လယ်သမားကငွေပေးချေမှု ပြီးဆုံးပြီလား?')">
                                <span class="need-pay">ငွေပေးချေမှု</span>
                            </a>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($row['reap_status'] == 1) { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_reap', 'ဒီလယ်သမား၏လယ်ဧကတွေကိုမရိတ်ရသေးဘူးဆိုတာသေချာပါသလား?')">
                                <span class="icon-large">🚜</span>
                            </a>
                        <?php } else { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=reap', 'ဒီလယ်သမား၏လယ်ဧကတွေကိုရိတ်သိမ်းပြီးပြီလား?')">
                                <span class="need-reap">ရိတ်သိမ်းရန်လိုအပ်မှု</span>
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>

            <?php if (!empty($todays_rows) && !empty($future_rows)) { ?>
                <tr><td colspan="9"><hr></td></tr>
            <?php } ?>

            <?php foreach ($future_rows as $row) { ?>
                <tr>
                    <td><?php echo $row['farmer_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone_number']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><?php echo $row['acre']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['amount']; ?></td>
                    <td>
                        <?php if ($row['payment_status'] == 1) { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_pay', 'ဒီလယ်သမား၏ငွေပေးချေမှုမပြီးဆုံးသေးသည်မှာ သေချာပါသလား?">
                                <span class="icon-large">✔️</span>
                            </a>
                        <?php } else { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=pay', 'ဒီလယ်သမားကငွေပေးချေမှု ပြီးဆုံးပြီလား?')">
                                <span class="need-pay">ငွေပေးချေမှု</span>
                            </a>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($row['reap_status'] == 1) { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=cancel_reap', 'ဒီလယ်သမား၏လယ်ဧကတွေကိုမရိတ်ရသေးဘူးဆိုတာသေချာပါသလား?')">
                                <span class="icon-large">🚜</span>
                            </a>
                        <?php } else { ?>
                            <a href="#" onclick="confirmAction('?id=<?php echo $row['request_id']; ?>&action=reap', 'ဒီလယ်သမား၏လယ်ဧကတွေကိုရိတ်သိမ်းပြီးပြီလား?')">
                                <span class="need-reap">ရိတ်သိမ်းရန်လိုအပ်မှု</span>
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php
// End output buffering and send output
ob_end_flush();
?>
