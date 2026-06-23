<?php
// Include necessary files
include "header.php";
require_once "db.php";

// Initialize message variable
$message = "";

// Initialize variables
$email = $location = $acre = $date = $car = $payment = $reap_status = $amount = 0;

// Get database connection
$con = Database::getConnection();

// Fetch acre price
$stat = "SELECT * FROM acre_price";
$result = $con->query($stat);
if ($row = $result->fetch_assoc()) {
    // Set amount from the fetched price
    $amount = (int)$row["price"];
}

// Check if the request method is GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Get the ID from the URL
    $id = $_GET["id"];

    
    if (!empty($id)) {
        // Fetch farmer request details using the ID
        $sql = "SELECT * FROM farmer_request WHERE request_id = $id";
        $result = $con->query($sql);
        
        if ($row = $result->fetch_assoc()) {
            // Set the variables from the database row
            $email = $row["email"];
            $location = $row["location"];
            $acre =(double)$row["acre"];  // Requested acres
            $date = $row["date"];
            $car = $row["car_status"];
        } else {
            $message = "No matching rows found";
        }

        // Calculate the total amount
        (double)$amount *= $acre;

        // Calculate total acres for the requested date (including the current request's acres)
        $sql = "SELECT SUM(acre) AS total_acres FROM farmer_request_accept WHERE date='$date'";
        $result = $con->query($sql);
        
        $totalAcres = $acre;  // Start with the current request's acres
        
        // If there are existing records for that date, sum the acres
        if ($row = $result->fetch_assoc()) {
            $totalAcres += $row['total_acres'];  // Add existing acres to the requested acres
        }

        // Debugging output
        echo "လယ်သမားတောင်းဆိုထားသော ဧကအရေအတွက် : $acre ဧက <br>";
        echo "စုစုပေါင်းဧက အရေအတွက်(လယ်သမားတောင်းဆိုထားသော ဧကအရေအတွက် အပါအဝင်): $totalAcres ဧက <br>";

        // Check if the total acres exceed 20
        if ($totalAcres > 20) {
            // If the total acres exceed 20, ask for confirmation
            echo "<script>
            function showCustomConfirm() {
            var overlay = document.createElement('div');
            overlay.style.position = 'fixed';
            overlay.style.top = '0';
            overlay.style.left = '0';
            overlay.style.width = '100%';
            overlay.style.height = '100%';
            overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
            overlay.style.display = 'flex';
            overlay.style.justifyContent = 'center';
            overlay.style.alignItems = 'center';
            overlay.style.zIndex = '1000';

            var confirmBox = document.createElement('div');
            confirmBox.style.backgroundColor = '#fff';
            confirmBox.style.width = '60%';
            confirmBox.style.padding = '20px';
            confirmBox.style.borderRadius = '10px';
            confirmBox.style.textAlign = 'center';
            confirmBox.style.boxShadow = '0px 4px 8px rgba(0, 0, 0, 0.2)';
            confirmBox.innerHTML = `
                <p style='font-size: 18px; line-height: 1.6;'>
                    လယ်သမားတောင်းဆိုထားသော ဧကအရေအတွက်သည် $date နေ့အတွက် ၂၀ဧက ကျော်နေပါသည်။ 
                    စုစုပေါင်းဧက အရေအတွက်မှာ(ယခုတောင်းဆိုထားသော ဧက အပါအဝင်) $totalAcres ဧကဖြစ်ပါသည်။ 
                    ယခုလယ်သမား၏ တောင်းဆိုမှုကို လက်ခံပါမည်လား?
                </p>
                <button onclick='acceptRequest()' style='padding: 10px 20px; margin: 10px; background-color: green; color: white; border: none; border-radius: 5px;'>လက်ခံပါမည်</button>
                <button onclick='rejectRequest()' style='padding: 10px 20px; margin: 10px; background-color: red; color: white; border: none; border-radius: 5px;'>လက်မခံပါ</button>
            `;

            overlay.appendChild(confirmBox);
            document.body.appendChild(overlay);

            window.acceptRequest = function() {
                document.body.removeChild(overlay);
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'process_request.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.send('action=accept_request&id=$id&email=$email&location=$location&acre=$acre&date=$date&car=$car&amount=$amount');

                xhr.onload = function() {
                    if (xhr.status == 200) {
                        alert('လယ်သမား၏ တောင်းဆိုမှုကို လက်ခံပြီးပါပြီ။');
                        window.location.href = 'look_farmer_request.php';
                    } else {
                        alert('There was an error processing your request.');
                    }
                };
            };

            window.rejectRequest = function() {
                document.body.removeChild(overlay);
                alert('လယ်သမား၏ တောင်းဆိုမှုကို လက်မခံပါ။');
                window.location.href = 'look_farmer_request.php';
            };
        }

        showCustomConfirm();
      </script>";

        } else {
            // If the total acres are within the limit, proceed with the insertion directly
            $sql = "INSERT INTO farmer_request_accept (email, location, acre, date, car_status, payment_status, reap_status, amount) 
                    VALUES ('$email', '$location', '$acre', '$date', '$car', '$payment', '$reap_status', '$amount')";
            $result = $con->query($sql);

            if ($result) {
                $sql = "DELETE FROM farmer_request WHERE request_id='$id'";
                $result = $con->query($sql);
                $mess = "စပါးရိတ်သိမ်းပေးရန် သင့်ရဲ့တောင်းဆိုမှု အောင်မြင်ပါတယ်";
                $sql = "INSERT INTO farmer_message(email, location, acre, date, accept_status, message_status, message,amount) 
                        VALUES ('$email', '$location', '$acre', '$date', 1, 1, '$mess','$amount')";
                $result = $con->query($sql);
                
                $message = "Inserted successfully into farmer_request_accept";
                // Redirect to the look_farmer_request page after success
                echo "<script>window.location.href = 'look_farmer_request.php';</script>";
            } 
        }
    } else {
        $message = "ID is empty";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Request</title>
</head>
<body>
    <h3><?php if (isset($message)) { echo $message; } ?></h3>
</body>
</html>
