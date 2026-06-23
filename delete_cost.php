<?php 
include "header.php";
require "db.php";
$con = Database::getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start = $_POST["start"];
    $end = $_POST["end"];
    $password = $_POST["password"];

    // Validate password
    $sql = "SELECT * FROM reaper WHERE password = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        // Password is correct, proceed with deletion
        $tables = ["cost", "farmer_request_accept", "farmer_request", "driver_car"];
        foreach ($tables as $table) {
            $sql = "DELETE FROM $table WHERE date BETWEEN ? AND ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("ss", $start, $end);
            $stmt->execute();
        }
        echo "<script>alert('သင်ရွေးချယ်လိုက်သော နေ့အတွင်း မှတ်တမ်းများကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။');</script>";
    } else {
        echo "<script>alert('စကားဝှက် မှားနေပါတယ်!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Records</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
        function confirmDeletion() {
            let start = document.getElementsByName('start')[0].value;
            let end = document.getElementsByName('end')[0].value;

            if (!start || !end) {
                alert("ရွေးချယ်မှု မပြုလုပ်ရသေးပါ။");
                return;
            }

            let confirmation = confirm(start + " နှင့် " + end + " ကြားက မှတ်တမ်းတွေကို ဖျက်မည်မှာ သေချာပါသလား?");
            if (confirmation) {
                let password = prompt("မှတ်တမ်းကို ဖျက်ရန်အတွက် စကားဝှက်ကို အတည်ပြုပေးပါ");
                if (password) {
                    document.getElementById("password").value = password;
                    document.getElementById("deleteForm").submit();
                } else {
                    alert("ရှေ့ဆက်ရန် စကားဝှက် လိုအပ်ပါတယ်");
                }
            }
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-lg">
            <div class="card-header bg-danger text-white text-center">
                <h3><i class="fas fa-trash-alt"></i> တစ်ရာသီ မှတ်တမ်းဖျက်ခြင်း</h3>
            </div>
            <div class="card-body">
                <form id="deleteForm" method="post">
                    <div class="mb-3">
                        <label for="start" class="form-label"><i class="fa fa-calendar"></i> စတင်နေ့မည့်ကို‌ရွေးချယ်ပါ</label>
                        <input type="date" name="start" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="end" class="form-label"><i class="fa fa-calendar-check"></i> ပြီးဆုံးသည့်နေ့ကိုရွေးချယ်ပါ</label>
                        <input type="date" name="end" class="form-control" required>
                    </div>
                    <input type="hidden" name="password" id="password">
                    <button type="button" class="btn btn-danger w-100" onclick="confirmDeletion()">
                        <i class="fas fa-trash"></i> ဖျက်မည်
                    </button>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>