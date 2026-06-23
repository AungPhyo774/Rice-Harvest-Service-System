<?php 
require_once "db.php";
include "header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Look Farmer Request</title>
    <!-- Add Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0px;
            padding:0px;
            background-color: #f9f9f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .action-buttons a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            background-color: #28a745;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }

        .action-buttons a:hover {
            background-color: #218838;
        }

        /* Style for the reject button container */
        .reject-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        /* Style for the reject button text */
        .reject-container a {
            color: #dc3545;
            font-weight: bold;
            text-decoration: none;
            font-size: 16px;
        }

        /* Style for the dropdown */
        .reject-options {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #f8d7da;
            min-width: 180px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            border-radius: 5px;
            z-index: 1;
        }

        .reject-options a {
            color:rgb(108, 114, 28);
            padding: 8px 16px;
            text-decoration: none;
            display: block;
            font-size: 14px;
            border-bottom: 1px solid #ddd;
        }

        /* Change background on hover for dropdown items */
        .reject-options a:hover {
            background-color: white;
        }

        /* Display dropdown when hovering over reject container */
        .reject-container:hover .reject-options {
            display: block;
        }
        .reject-container:hover a {
    color:rgb(255, 115, 80); /* Coral color */
}

    </style>
</head>
<style>
    body{
        background-color:skyblue;
    }
</style>
<body>

<table>
<h3>စပါးရိတ်သိမ်းရန် တောင်းဆိုထားသော လယ်သမားများ</h3>
    <thead>
    
        <tr>
            <th>အီးမေးလ်</th>
            <th>တည်နေရာ</th>
            <th>ဧက</th>
            <th>နေ့ရက်</th>
            <th>လုပ်ဆောင်ချက်များ</th>
        </tr>
    </thead>
    <tbody>
        
        <?php 
        
        $con = Database::getConnection();
        $sql = "SELECT * FROM farmer_request";
        $result = $con->query($sql);

        while ($row = $result->fetch_assoc()) {
            echo "
            
            <tr>
                    <td>{$row['email']}</td>
                    <td>{$row['location']}</td>
                    <td>{$row['acre']}</td>
                    <td>{$row['date']}</td>
                    <td class='action-buttons'>
                        <a href='/project/farmer_request_accept.php?id={$row['request_id']}'>
                            <i class='fas fa-check-circle'></i> လက်ခံသည်
                        </a> 
                        | 
                        <div class='reject-container'>
                            <a href='#'><i class='fas fa-times-circle'></i> ငြင်းပယ်သည်</a>
                            <div class='reject-options'>
                                <a href='/project/farmer_request_reject.php?id={$row['request_id']}&reason=Unavailable Acre'>
                                    တောင်းဆိုထားသော လယ်ဧက ပြည့်နေသောကြောင့် ငှားမရနိုင်ပါ။
                                </a>
                                <a href='/project/out_of_location.php?id={$row['request_id']}&reason=Out of Location'>
                                    သင့်တောင်းဆိုမှုသည် သတ်မှတ်ဧရိယာ အတွင်းမရှိပါ။
                                </a>
                            </div>
                        </div>
                    </td>
                  </tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
