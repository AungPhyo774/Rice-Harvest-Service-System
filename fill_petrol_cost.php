<?php 
include "header.php";
require_once "db.php";
$con = Database::getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cost = $_POST["cost"];
    $number = $_POST["number"];
    $date = $_POST["date"];
    $type = $_POST["type"];
    $name="petrol";
    $sql = "INSERT INTO cost(name,cost, number, type, date) VALUES('$name','$cost', '$number', '$type', '$date')";
    $result = $con->query($sql);
    if ($result) {
        echo "<script>alert('Successful');</script>";
    } else {
        echo "<script>alert('Not Successful');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fill Cost Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <h2 class="text-center mb-4">ဓာတ်ဆီကုန်ကျစရိတ်ထည့်သွင်းခြင်း</h2>

            <form method="post">
                <!-- Cost Input -->
                <div class="mb-3">
                    <label for="cost" class="form-label">ကုန်ကျစရိတ်</label>
                    <input type="text" class="form-control" name="cost" id="cost" required>
                </div>

                <!-- Number Input -->
                <div class="mb-3">
                    <label for="number" class="form-label">အရေအတွက်</label>
                    <input type="text" class="form-control" name="number" id="number" required>
                </div>

                <!-- Type Selection -->
                <div class="mb-3">
                    <label for="type" class="form-label">အမျိုးအစား</label>
                    <select class="form-select" name="type" id="type">
                        <option value="liter">လီတာ</option>
                        <option value="garlan">ဂါလန်</option>
                        <option value="paper">ပေပါ</option>
                    </select>
                </div>

                <!-- Date Input -->
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" id="date" required>
                </div>

                <!-- Submit and Reset Buttons -->
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">ထည့်သွင်းပါ</button>
                    <button type="reset" class="btn btn-secondary">ပယ်ဖျက်မည်</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->

</body>
</html>
