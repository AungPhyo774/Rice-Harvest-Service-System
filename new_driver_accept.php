<?php
// Include database connection
require_once "db.php";



if (isset($_GET['email'])) {
    $email = $_GET['email'];

    // Connect to Database
    $con = Database::getConnection();

    // Update driver status to 1 (accepted)
    $sql = "UPDATE driver SET status = 1 WHERE email = '$email'";
    $result1 = $con->query($sql);
    if($result1)
    {
        header("Location: /project/new_driver_request.php");
        exit();
    }
 
}





?>
