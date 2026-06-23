<?php 
include "farmer_header.php";


$message = "";
$email = $_SESSION["farmer_email"]; // Fetch the farmer's email from session




if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $location = trim($_POST["location"]);
    $acre = trim($_POST["acre"]);
    $date = trim($_POST["date"]);
  

    // Check if the requested date is in the past
    $current_date = date("Y-m-d"); // Get the current date in the format 'YYYY-MM-DD'

    if ($date < $current_date) {
        $message = "Invalid date. The requested date cannot be earlier than today's date.";
    } elseif (!empty($email) && !empty($location) && !empty($acre) && !empty($date)) {
        
        $sql = "INSERT INTO farmer_request (email, location, acre, date) VALUES ( ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("ssss", $email, $location, $acre, $date);
            if ($stmt->execute()) {
                $message = "စပါးရိတ်သိမ်းရန်တောင်းဆိုမှု အောင်မြင်ပါတယ်";
            } else {
                $message = "Query execution error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "SQL statement preparation failed.";
        }
    } else {
        $message = "စာသားများဖြည့်သွင်းပါ!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image:url("photo18.jpg");
            background-size:cover;
            background-position:center;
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
        .form-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 60%;
            margin: auto;
        }
        h3 {
            color: #333;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .btn-reset {
            background-color: #d9534f;
            color: white;
        }
        .btn-reset:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>


    <div class="content">
        
        <h3><?php echo $message; ?></h3>
        <div class="form-container">
            <form method="post">
            <h2>စပါး ရိတ်သိမ်းရန်တောင်းဆိုခြင်း
            </h2>
                <input type="hidden" name="farmer_email" value="<?php echo $email; ?>">
                <div class="form-group">
                    <label for="location">တည်နေရာ</label>
                    <input type="text" id="location" class="form-control" name="location" required>
                </div>
                <div class="form-group">
                    <label for="acre">ဧက</label>
                    <input type="number" id="acre" class="form-control" step="0.00001" name="acre" required>
                </div>
                <div class="form-group">
                    <label for="date">နေ့စွဲ</label>
                    <input type="date" id="date" class="form-control" name="date" required>
                </div>
              <div>***တောင်းဆိုမှုကို (၂) ရက်ကြိုတင်၍ ပြုလုပ်ပေးပါ။</div>
                <button type="submit" class="btn">တောင်းဆိုမှု ပြုလုပ်မည်</button>
                <button type="reset" class="btn btn-reset">ဖျက်သိမ်းမည်</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
