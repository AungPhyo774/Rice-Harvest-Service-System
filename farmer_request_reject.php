<?php
// Include necessary files
include "header.php";
require_once "db.php";

// Initialize message variable
$message = "";
$email = $location = $acre = $date = $car = $payment = $reap_status = $amount = 0;
// Get database connection
$con = Database::getConnection();

/**
 * This method checks for the next available date that doesn't exceed 20 acres.
 * @param float $acre - The number of acres requested
 * @return string - The next available date in Y-m-d format
 */
function getNextAvailableDate($acre) {
    global $con;

    // Ensure $acre is a float
    $acre = (float) $acre;

    // Start from tomorrow (next day)
    $nextDate = date('Y-m-d', strtotime('+1 day')); // Start checking from tomorrow

    // Loop until a free date is found
    while (true) {
        // Query the total acres for the current date
        $sql = "SELECT SUM(acre) AS total_acres FROM farmer_request_accept WHERE date='$nextDate'";
        $result = $con->query($sql);

        // Initialize the total acres for the current date
        $totalAcres = 0.0;

        // Check if there are any existing requests for this date
        if ($row = $result->fetch_assoc()) {
            $totalAcres = isset($row['total_acres']) ? (float) $row['total_acres'] : 0.0;
        }

        // Check if the total acres for the date, including the current request, exceeds 20
        if (($totalAcres + $acre) <= 20.0) {
            // If the total acres don't exceed 20, return this date
            return $nextDate;
        } else {
            // Otherwise, check the next day
            $nextDate = date('Y-m-d', strtotime($nextDate . ' +1 day'));
        }
    }
}

// Check if the request method is GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Get the ID, date, and acre from the URL parameters
    $id = $_GET["id"];
    
   
    if (!empty($id)) {
        // Fetch farmer request details using the ID
        $sql = "SELECT * FROM farmer_request WHERE request_id = $id";
        $result = $con->query($sql);
        
        if ($row = $result->fetch_assoc()) {
            // Set the variables from the database row
            $email = $row["email"];
            $location = $row["location"];
            $acre = $row["acre"];  // Requested acres
            $date = $row["date"];
            $car = $row["car_status"];
        } else {
            $message = "No matching rows found";
        }}

    // Check the requested date
    $sql = "SELECT SUM(acre) AS total_acres FROM farmer_request_accept WHERE date='$date'";
    $result = $con->query($sql);
    $totalAcres = 0.0;
    
    if ($row = $result->fetch_assoc()) {
        $totalAcres = isset($row['total_acres']) ? (float) $row['total_acres'] : 0.0;
    }

    // If the requested date exceeds 20 acres, find the next available date
    if (($totalAcres + $acre) > 20.0) {
        // Get the next available date
        $nextAvailableDate = getNextAvailableDate($acre);
        $sql = "DELETE FROM farmer_request WHERE request_id='$id'";
                $result = $con->query($sql);
                $mess = "တောင်းပန်ပါတယ်! သင်တောင်းဆိုထားသော $date နေ့တွင် ဧက အရေအတွက်ပြည့်နေသောကြောင့် ရိတ်သိမ်းမှုမပေးနိုင်ပါ။";
                $sql = "INSERT INTO farmer_message(email, location, acre, date, accept_status, message_status, message) 
                        VALUES ('$email', '$location', '$acre', '$nextAvailableDate', 0, 1, '$mess')";
                $result = $con->query($sql);
    } else {
        $message = "လယ်သမားတောင်းဆိုထာသော နေ့ရက်သည် ဧကမပြည့်သောကြောင့် ငြင်းပယ်၍ မရပါ။";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Request Accept</title>
</head>
<body>
    <h3><?php if (isset($message)) { echo $message; } ?></h3>
</body>
</html><a href="look_farmer_request.php">လယ်သမား ကားငှားခြင်းသို့</a>
