<?php 

require "db.php";
$con=Database::getConnection();
$email = $location = $acre = $date = $car = $payment = $reap_status = $amount = 0;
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
            $sql = "DELETE FROM farmer_request WHERE request_id='$id'";
            $result = $con->query($sql);
            $mess = "out";
            $sql = "INSERT INTO farmer_message(email, location, acre, date, accept_status, message_status, message) 
                    VALUES ('$email', '$location', '$acre', '$date', 0, 1, '$mess')";
            $result = $con->query($sql);

            header("Location: /project/look_farmer_request.php");
            exit();
        } else {
            $message = "No matching rows found";
        }}

    
      
    }
?>