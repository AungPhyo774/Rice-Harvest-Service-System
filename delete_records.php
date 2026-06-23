<?php
// Start the session if it's not already started
session_start();

// Connect to the database
require_once "db.php";
$con = Database::getConnection();

// Get today's date (in the format YYYY-MM-DD)
$currentDate = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime($currentDate . ' +1 day'));
echo $currentDate;
// Create the query to delete records
$sql = "DELETE FROM farmer_message 
        WHERE accept_status = 1 
        AND DATE_ADD(date, INTERVAL 1 DAY) = '$tomorrow'";

// Execute the query
if ($con->query($sql) === TRUE) {
    echo "Records deleted successfully.";
} else {
    echo "Error deleting records: " . $con->error;
}

// Close the database connection
$con->close();
?>
