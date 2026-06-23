<?php 
session_start();

if(!$_SESSION["farmer_email"] && $_SESSION["farmer_email"] !== true) {
    header("Location: /project/farmer_login.php");
    exit();
}
$email = $_SESSION["farmer_email"];
require_once "db.php"; 

$conn = Database::getConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-size: 14px; /* Reduce font size for the entire page */
            background-image:url("photo18.jpg");
            background-repeat:no-repeat;
            background-size:cover;
        }

        .content {
            padding: 15px; /* Reduced padding for content */
        }

        h2 {
            font-size: 20px; /* Reduced heading size */
            color: #333;
        }

        .table th, .table td {
            text-align: center;
            padding: 8px; /* Reduced padding in table cells */
        }

        .status {
            font-weight: bold;
        }

        .status-paid {
            color: green;
        }

        .status-pending {
            color: red;
        }

        .status-reaped {
            color: blue;
        }

        .status-awaiting {
            color: orange;
        }

        /* Bell Icon Styling */
        .bell-container {
            position: fixed;
            top: 15px;  /* Adjusted top distance */
            right: 15px; /* Adjusted right distance */
            z-index: 9999;
        }

        .bell-icon {
            font-size: 25px; /* Reduced icon size */
            color: rgb(255, 0, 0);
        }

        /* Back Button Styling */
        .back-button {
            margin-top: 10px; /* Reduced margin */
            margin-bottom: 15px; /* Reduced margin */
        }

        .btn-custom {
            font-size: 14px; /* Reduced button text size */
            padding: 8px 15px; /* Reduced button padding */
        }
    </style>
</head>
<body>

<!-- Bell Icon that links to farmer_noti.php -->
<div class="bell-container">
    <a href="/project/farmer_noti.php?id=<?php echo $email; ?>">
        <i class="fas fa-bell bell-icon"></i>
    </a>
</div>

<!-- Back Button -->
<div class="back-button text-center">
    <a href="javascript:history.back()" class="btn btn-primary btn-custom">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="content">
    <h2 class="text-center mb-4">Check Payment</h2>

    <!-- Table for Requests -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Location</th>
                <th>Acre</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Reap Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $email = $_SESSION["farmer_email"];
            $sql = "SELECT * FROM farmer, farmer_request_accept WHERE farmer.email = farmer_request_accept.email AND farmer.email = '$email' ORDER BY farmer_request_accept.date, farmer_request_accept.request_id";
            $result = $conn->query($sql);
            $count = 1;

            while ($row = $result->fetch_assoc()) {
                $payment_status = $row['payment_status'] == 1 
                    ? '<span class="status status-paid">✔️ Paid</span>' 
                    : '<span class="status status-pending">❌ Need Pay</span>';
                    
                $reap_status = $row['reap_status'] == 1 
                    ? '<span class="status status-reaped">🚜 Reaped</span>' 
                    : '<span class="status status-awaiting">🌾 Need Reap</span>';
            ?>
            <tr>
                <td><?php echo $count++; ?></td>
                <td><?php echo htmlspecialchars($row['farmer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td><?php echo htmlspecialchars($row['acre']); ?></td>
                <td><?php echo htmlspecialchars($row['date']); ?></td>
                <td><?php echo htmlspecialchars($row['amount']); ?></td>
                <td><?php echo $payment_status; ?></td>
                <td><?php echo $reap_status; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
