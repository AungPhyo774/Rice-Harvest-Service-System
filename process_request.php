<?php
require_once "db.php";

// Get database connection
$con = Database::getConnection();

// Check if the action is to accept the request
if (isset($_POST['action']) && $_POST['action'] == 'accept_request') {
    // Get the data from the AJAX request
    $id = $_POST['id'];
    $email = $_POST['email'];
    $location = $_POST['location'];
    $acre = $_POST['acre'];
    $date = $_POST['date'];
    $car = $_POST['car'];
    $amount = $_POST['amount'];
    $payment = 0;  // Add your logic for payment status
    $reap_status = 0;  // Add your logic for reap status

    // Insert data into farmer_request_accept table
    $sql = "INSERT INTO farmer_request_accept (email, location, acre, date, car_status, payment_status, reap_status, amount) 
            VALUES ('$email', '$location', '$acre', '$date', '$car', '$payment', '$reap_status', '$amount')";
    $result = $con->query($sql);

    if ($result) {
        // Delete the original request
        $sql = "DELETE FROM farmer_request WHERE request_id='$id'";
        $result = $con->query($sql);

        if ($result) {
            // Send a success message to the farmer
            $mess = "သင့်ရဲ့တောင်းဆိုမှု အောင်မြင်ပါတယ်";
            $sql = "INSERT INTO farmer_message(email, location, acre, date, accept_status, message_status, message,amount) 
                    VALUES ('$email', '$location', '$acre', '$date', 1, 1, '$mess','$amount')";
            $result = $con->query($sql);

            if ($result) {
                echo "Request processed successfully.";
            } else {
                echo "Error sending message.";
            }
        } else {
            echo "Error deleting the original request.";
        }
    } else {
        echo "Error accepting the request.";
    }
}
?>
