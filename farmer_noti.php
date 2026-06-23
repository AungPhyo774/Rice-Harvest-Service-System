<?php
session_start();
if (!$_SESSION["farmer_email"] && $_SESSION["farmer_email"] !== true) {
    header("Location: /project/farmer_login.php");
    exit();
}

require_once "db.php";
$conn = Database::getConnection();
$amount=0;
$email = $_SESSION["farmer_email"];

// Fetch messages for this farmer
$sql = "SELECT * FROM farmer_message WHERE email = '$email' ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        
        $messages[] = $row;
    }
} else {
    $messages = [];
}
$currentDate = date('Y-m-d');
$sql="UPDATE farmer_message SET message_status=0 WHERE message_status=1 AND email='$email'";
$result=$conn->query($sql);
$sql="UPDATE farmer_message SET reject_date='$currentDate' WHERE accept_status=0 AND email='$email'";
$result=$conn->query($sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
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
    .notification-box {
        background-color: #fff;
        border: 1px solid #ddd;
        padding: 20px;
        margin-bottom: 15px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .notification-box.accepted {
        border-left: 5px solid green;
        background-color: #e0f7e0; /* Light green background for accepted */
    }
    .notification-box.rejected {
        border-left: 5px solid red;
        background-color: #ffdddd; /* Light red background for rejected */
    }
    .notification-box h5 {
        margin-top: 0;
    }
    .notification-box p {
        margin: 5px 0;
    }
    .notification-box .date {
        font-size: 12px;
        color: #888;
    }
    .notification-box .acre {
        font-weight: bold;
    }
    .notification-box .message {
        font-size: 14px;
    }
    .notification-box .available-date {
        font-size: 14px;
        color: #333;
        font-weight: bold;
    }
    .bell-container {
        position: fixed; /* Fix the bell icon */
        top: 20px;  /* Distance from the top */
        right: 20px; /* Distance from the right */
        z-index: 9999; /* Ensure the bell is on top of other elements */
    }
    .bell-icon {
        font-size: 30px;
        color: #ffcc00; /* Visible yellow color */
    }
</style>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <h2 style="font-size: 20px; text-align: center;">လယ်သမား</h2>
        <a href="/project/farmer_request.php"><i class="fas fa-cogs"></i> စပါးရိတ်သိမ်းရန်တောင်းဆိုမှု</a>
        <a href="/project/farmer_change_password.php" class="fas fa-cogs">စကားဝှက် ပြောင်းလဲမည် </a>
        <a href="/project/farmer_logout.php" class="logout">Logout <i class="fas fa-sign-out-alt"></i></a>
    </div>

    <!-- Bell Icon that links to farmer_noti.php and shakes if status is 1 -->
    <div class="bell-container">
        <a href="/project/farmer_noti.php?id=<?php echo $email; ?>">
            <i id="bell-icon" class="fas fa-bell bell-icon"></i>
        </a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>စပါးရိတ်သိမ်းသူမှ အကြောင်းပြန်ထားမှုများ</h2>

        <?php if (empty($messages)): ?>
            <div class="alert alert-warning" role="alert">
                စပါးရိတ်သိမ်းသူမှ အကြောင်းပြန်ထားခြင်းမရှိပါ။
            </div>
        <?php else: ?>
            <?php foreach ($messages as $message): ?>
                <div class="notification-box <?php echo $message['accept_status'] == 1 ? 'accepted' : 'rejected'; ?>">
                    <h5>တောင်းဆိုထားမှု အခြေအနေ: <?php echo $message['accept_status'] == 1 ? 'လက်ခံသည်' : 'ငြင်းပယ်သည်'; ?></h5>

                    <?php if ($message['accept_status'] == 1): ?>
                        <p class="date">နေ့စွဲ <?php echo $message['date']; ?></p>
                        <p class="acre"><?php echo $message['acre']; ?> ဧက</p>
                        <p class="acre"> ကျသင့်ငွေ <?php echo $message['amount']; ?> </p>
                        <p class="message"><?php echo $message['message']; ?></p>
                        <h5>စပါး သယ်ယူပို့ဆောင်ရန် လိုအပ်လျှင် <a href="/project/car_to_farmer.php?date=<?php echo $message['date']; ?>">ဤနေရာကိုနှိပ်ပါ</a></h5>
                    <?php elseif ($message['accept_status'] == 0 && $message['message'] == 'out'): ?>
                        <p class="acre"><?php echo $message['acre']; ?> ဧက</p>
                        <p class="location">တည်နေရာ: <?php echo $message['location']; ?></p>
                        <p class="message">သင့်တည်နေရာသည် သတ်မှတ်ထားသော ဧရိယာအတွင်းတွင် မရှိပါ</p>
                    <?php else: ?>
                        <p class="message"><?php echo $message['message']; ?> </p>
                        <p class="available-date"> <?php echo $message['date']; ?> နေ့တွင် ရိတ်သိမ်းပေးနိုင်ပါသည်။</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Ensure JavaScript runs after DOM is fully loaded
            var status = <?php echo $status; ?>;
            var bellIcon = document.getElementById("bell-icon");

            console.log("Status value: " + status);  // Log the status to the console

            if (status === 1) {
                bellIcon.classList.add("shake"); // Apply shaking effect if status is 1
            } else {
                bellIcon.classList.remove("shake"); // Remove shaking effect if status is 0
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
