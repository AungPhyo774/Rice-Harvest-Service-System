<?php 
require "db.php";
$con = Database::getConnection();
$date = trim($_GET["date"]);

$sql = "SELECT * FROM driver_car WHERE date = '$date'";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Availability</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .table {
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .table th, .table td {
            padding: 12px;
            text-align: center;
        }
        .table th {
            background-color: #4CAF50;
            color: white;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .table tbody tr:hover {
            background-color: #d1f7d1;
        }
        .alert {
            background-color: #f8d7da;
            color: #721c24;
            border-radius: 5px;
            padding: 15px;
            font-size: 18px;
            text-align: center;
        }
        .icon-container {
            text-align: center;
            margin-top: 20px;
        }
        .icon-container i {
            font-size: 60px;
            color: #4CAF50;
            margin-bottom: 10px;
        }

        /* Fixed "Back" Button */
        .back-btn-container {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 9999;
        }
        .back-btn {
            background-color: #4CAF50;
            color: white;
            font-size: 18px;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s;
        }
        .back-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<!-- Fixed Back Button -->
<div class="back-btn-container">
    <a href="/project/farmer_noti.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="container">
    <h2 class="text-center mb-4">Driver Availability for <?php echo $date; ?> <i class="fas fa-calendar-day"></i></h2>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>Name <i class="fas fa-user"></i></th>
                    <th>Phone <i class="fas fa-phone"></i></th>
                    <th>Baskets <i class="fas fa-box"></i></th>
                    <th>Date <i class="fas fa-calendar-alt"></i></th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['no_basket']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert">
            <i class="fas fa-exclamation-triangle"></i> There is no driver available on <?php echo $date; ?>.
        </div>
    <?php endif; ?>

    <!-- Icon to indicate no driver found -->
    <div class="icon-container">
        <?php if ($result->num_rows == 0): ?>
            <i class="fas fa-truck-moving"></i>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
