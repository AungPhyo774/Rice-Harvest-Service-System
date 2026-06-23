<?php
include "header.php"; 
require "db.php";
$count = 1;
$con = Database::getConnection();
$sql = "SELECT * FROM farmer, farmer_request_accept WHERE farmer.email = farmer_request_accept.email and farmer_request_accept.payment_status=1 ORDER BY farmer_request_accept.date, farmer_request_accept.request_id";
$result = $con->query($sql);
$arr = [];
$total_revenue = 0;

while($row = $result->fetch_assoc()) {
    $arr[] = $row;
    $total_revenue += $row['amount']; // Calculate total revenue
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Revenue</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f6f8;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .table {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        th {
            text-align: center;
        }
        td {
            text-align: center;
        }
        .card-header {
            background-color: #28a745;
            color: white;
            font-weight: bold;
        }
        .btn-custom {
            background-color: #17a2b8;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }
        .btn-custom:hover {
            background-color: #138496;
        }
        .total-revenue {
            font-size: 20px;
            font-weight: bold;
            color: #28a745;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow-lg">
        <div class="card-header text-center">
            <h3><i class="bi bi-cash-stack"></i> Detail Revenue</h3>
        </div>
        <div class="card-body">

            <!-- Table for Farmer Request Details -->
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>အမည်</th>
                        <th>တည်နေရာ</th>
                        <th>ဧက</th>
                        <th>နေ့စွဲ</th>
                        <th>ပမာန</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($arr as $a): ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo $a['farmer_name']; ?></td>
                            <td><?php echo $a['location']; ?></td>
                            <td><?php echo $a['acre']; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($a['date'])); ?></td>
                            <td><?php echo number_format($a['amount'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Display Total Revenue -->
            <div class="text-center mb-4">
                <p class="total-revenue">
                    <i class="bi bi-cash-stack"></i> Total Revenue: <?php echo number_format($total_revenue, 2); ?> ကျပ်
                </p>
            </div>

            <!-- Back Button -->
            <div class="text-center mt-4">
                <a href="/project/season.php" class="btn btn-custom">
                    <i class="bi bi-arrow-left-circle"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
