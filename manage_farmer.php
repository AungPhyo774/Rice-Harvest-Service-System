<?php
include "header.php";
require_once "db.php";
$con = Database::getConnection();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<style>
    body{
        background-color:skyblue;
    }
</style>
<body>
    <div class="container my-5">
        <h2>လယ်သမားအမည်တင်သွင်းသူစာရင်း</h2>
        

        <!-- Search Bar -->
        <input type="text" id="search" class="form-control" placeholder="လယ်သမား၏ အချက်အလက်ရှာရန်">

        <br>

        <!-- Table to Display Results -->
        <table class="table">
            <thead>
                <tr>
                    <th>အမည်</th>
                    <th>အီးမေးလ်</th>
                    <th>ဖုန်းနံပါတ်</th>
                    <th>လိပ်စာ</th>
                    <th>စကားဝှက်</th>
                    <th>လုပ်ဆောင်ချက်များ</th>
                </tr>
            </thead>
            <tbody id="driverTable">
                <?php 
                $sql = "SELECT * FROM farmer where status=1";
                $result = $con->query($sql);
                if (!$result) {
                    die("Invalid query: " . $con->error);
                }
                while ($row = $result->fetch_assoc()) {
                    echo "
                        <tr>
                            <td>$row[farmer_name]</td>
                            <td>$row[email]</td>
                            <td>$row[phone_number]</td>
                            <td>$row[village_name]</td>
                            <td>$row[password]</td>
                            <td>
                                <a class='btn btn-primary btn-sm' href='/project/edit_farmer.php?id=$row[email]'>ပြင်ဆင်မည်</a>
                                <a class='btn btn-danger btn-sm' href='/project/delete_farmer.php?id=$row[email]'>ဖျက်မည်</a>
                            </td>
                        </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- AJAX Script for Live Search -->
    <script>
        $(document).ready(function(){
            $("#search").on("keyup", function(){
                let searchText = $(this).val();
                $.ajax({
                    url: "search_driver_ajax.php",
                    method: "POST",
                    data: {query: searchText},
                    success: function(response){
                        $("#driverTable").html(response);
                    }
                });
            });
        });
    </script>

</body>
</html>
