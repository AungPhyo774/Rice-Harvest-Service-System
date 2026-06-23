<?php 
session_start();
if (!isset($_SESSION["driver_email"]) && $_SESSION["driver_email"] !== true) {
    header("Location: /project/driver_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .header-container {
            background-color: #4CAF50;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: white;
            text-align: center;
        }
        .header-container h1 {
            margin-bottom: 15px;
            font-size: 2rem;
        }
        .header-container h2 {
            margin-top: 15px;
            font-size: 1.5rem;
        }
        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
        .welcome-text {
            font-size: 18px;
            font-weight: bold;
        }
        .nav-link {
            color: #4CAF50 !important;
            font-size: 18px;
            margin: 10px;
        }
        .nav-link:hover {
            color: #45a049 !important;
        }
    </style>
</head>
<body>

<div class="header-container">
    <h1><i class="fas fa-user-circle"></i> Welcome to Driver Dashboard</h1>
    <?php if (isset($_SESSION["driver_email"]) && isset($_SESSION["driver_name"])) { ?>
        <p class="welcome-text">Hello, <?php echo $_SESSION["driver_name"]; ?>!</p>
        <a href="/project/driver_logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    <?php } ?>
    
   
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
