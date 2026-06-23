<?php 
include "header.php";
?>
<style>
   body{
    background-color:skyblue;
   }
</style>
<body>
<div class="container mt-4">
    <h3 class="text-center mb-4"> <i class="fas fa-users"></i> လယ်သမားအဖွဲ့ဝင် တောင်းဆိုမှု</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th> <i class="fas fa-user"></i> အမည်</th>
                    <th> <i class="fas fa-envelope"></i> အီးမေးလ်</th>
                    <th> <i class="fas fa-phone"></i> ဖုန်းနံပါတ်</th>
                    <th> <i class="fas fa-map-marker-alt"></i> လိပ်စာ</th>
                    <th> <i class="fas fa-key"></i> စကားဝှက်</th>
                    <th> <i class="fas fa-cogs"></i> လုပ်ဆောင်ချက်များ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once "db.php";
                $con = Database::getConnection();
                $sql = "SELECT * FROM farmer WHERE status=0";
                $result = $con->query($sql);
                $total = mysqli_num_rows($result);
                
                if ($total > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "
                        <tr>
                            <td>" . htmlspecialchars($row['farmer_name']) . "</td>
                            <td>" . htmlspecialchars($row['email']) . "</td>
                            <td>" . htmlspecialchars($row['phone_number']) . "</td>
                            <td>" . htmlspecialchars($row['village_name']) . "</td>
                            <td>" . htmlspecialchars($row['password']) . "</td>
                            <td class='text-center'>
                                <a href='/project/new_farmer_accept.php?email=" . urlencode($row['email']) . "' class='btn btn-success btn-sm'>
                                    <i class='fas fa-check'></i> လက်ခံသည်
                                </a>
                                <a href='/project/farmer_reject.php?email=" . urlencode($row['email']) . "' class='btn btn-danger btn-sm'>
                                    <i class='fas fa-times'></i> ငြင်းပယ်သည်
                                </a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-danger'><strong>အဖွဲ့ဝင် တောင်းဆိုထားမှု မရှိပါ။</strong></td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>