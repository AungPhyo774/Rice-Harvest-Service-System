<?php
// Include database connection
include 'db.php';
include "header.php";
$conn = Database::getConnection();
// Initialize total cost
$total_cost = 0;
$counter = 1; // Initialize counter for row numbers

// Fetch records from the database ordered by date
$sql = "SELECT * FROM cost ORDER BY date ASC"; // Use DESC for descending order
$result = $conn->query($sql);

// Check if there are results
if ($result->num_rows > 0) {
    echo "<div class='container mt-5'>";
    echo "<div class='card shadow p-4'>";
    echo "<h2 class='text-center text-primary mb-4'><i class='bi bi-wallet'></i> Cost Details</h2>";
    echo "<table class='table table-striped table-bordered'>";
    echo "<thead class='table-dark'>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Cost</th>
                <th>Number</th>
                <th>Type</th>
                <th>Date</th>
            </tr>
          </thead>";
    
    // Output each row
    while ($row = $result->fetch_assoc()) {
        // Add the cost to the total cost (this is the total cost sum)
        $total_cost += $row['cost'];

        // Display row data
        echo "<tr>
                <td>" . $counter++ . "</td>  <!-- Increment counter for each row -->
                <td>" . $row['name'] . "</td>
                <td>" . number_format($row['cost'], 2) . "</td>
                <td>" . $row['number'] . "</td>
                <td>" . $row['type'] . "</td>
                <td>" . date('d-m-Y', strtotime($row['date'])) . "</td>
            </tr>";
    }
    
    // Close the table
    echo "</table>";
    
    // Display total cost (sum of all costs)
    echo "<div class='text-end'>
            <h3 class='text-success'><i class='bi bi-cash-stack'></i> Total Cost: " . number_format($total_cost, 2) . " ကျပ်</h3>
          </div>";
    
    // Back button
    echo "<div class='text-center mt-4'>
            <a href='season.php' class='btn btn-primary'>
                <i class='bi bi-arrow-left'></i> Back
            </a>
          </div>";
    
    echo "</div>";
    echo "</div>";
} else {
    echo "<div class='container mt-5'>
            <div class='alert alert-warning text-center' role='alert'>
                <i class='bi bi-exclamation-circle'></i> No data found!
            </div>
          </div>";
}

$conn->close();
?>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
