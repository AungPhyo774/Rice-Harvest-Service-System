<?php 
require "db.php";
include "header.php";
$con = Database::getConnection();

$cost = $revenue = $total_amount=$total_cost = 0;
$profit_message = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : null;
    $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : null;

    if ($start_date && $end_date) {
        $start_date = $con->real_escape_string($start_date);
        $end_date = $con->real_escape_string($end_date);

        // Query for costs within the selected date range
        $sql = "SELECT * FROM cost WHERE date BETWEEN '$start_date' AND '$end_date'";
        $result = $con->query($sql);
        while ($row = $result->fetch_assoc()) {
            $cost += $row["cost"];
        }
        $total_cost = $cost;

        // Query for revenue within the selected date range
        $sql = "SELECT * FROM farmer_request_accept 
                WHERE reap_status = 1 AND payment_status = 1 
                AND date BETWEEN '$start_date' AND '$end_date'";
        $result = $con->query($sql);
        while ($row = $result->fetch_assoc()) {
            $revenue += $row["amount"];
        }
        $total_amount += $revenue;

        $profit = $total_amount - $total_cost;

        // Determine if it's a profit or loss
        if ($profit > 0) {
            $profit_message = "<div class='alert alert-success'>🎉 သင်သည် ဤအချိန်အတွင်း အမြတ်<strong> $profit </strong>ကျပ် ရရှိခဲ့ပါသည်🎉</div>";
        } elseif ($profit < 0) {
            $profit=abs($profit);
            $profit_message = "<div class='alert alert-danger'>😞 သင်သည် ဤအချိန်အတွင်း အရှံး <strong>$profit</strong>ကျပ် ရှိခဲ့ပါတယ် 😞.</div>";
        } else {
            $profit_message = "<div class='alert alert-warning'>⚖️ သင်သည် ဤအချိန်အတွင်း ရိတ်သိမ်းထားမှု မရှိပါ ⚖️.</div>";
        }
    } else {
        $profit_message = "<div class='alert alert-danger'>❌ ရိတ်သိမ်းမှုစတင်သည့်နေ့နှင့် ပြီးဆုံးသည့်နေ့အား ရွေးချယ်ပေးပါ</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style>
    
        body{
            background-color:skyblue;
            
        }
</style>
 <body>
      <div class="container">
     <div class="card text-center p-4">
         <h2 class="mb-4">📊 စပါးရိတ်သိမ်းသူ၏ ရှုံး/မြတ်တွက်ချက်ခြင်း</h2>
        
          <form method="post">
             <div class="mb-3">
                 <label for="start_date" class="form-label">ရိတ်သိမ်းမှုစတင်မည့်နေ့ကိုရွေးချယ်ပါ</label>
                 <input type="date" class="form-control" id="start_date" name="start_date" >
             </div>
             <div class="mb-3">
                 <label for="end_date" class="form-label">ရိတ်သိမ်းမှုပြီးဆုံးမည့်နေ့ကိုရွေးချယ်ပါ</label>
                 <input type="date" class="form-control" id="end_date" name="end_date" >
             </div>
             <button hover type="submit" class="btn btn-custom w-100">တွက်ချက်ပါ</button>
            </form>

            <!-- Total Revenue and Total Cost Display -->
          <div class="row mt-4">
            <div class="col-md-6">
                <div class="card bg-light shadow p-3">
                    <h4 class="text-success">
                        <i class="bi bi-cash-stack"></i> စုစုပေါင်း ဝင်ငွေ
                    </h4>
                    <p class="fs-4 fw-bold"><?php echo number_format($total_amount, 2); ?>ကျပ်</p>
                    <!-- Link to detailed revenue page -->
                    <a href="/project/show_revenue.php" class="btn btn-link">အသေးစိတ် ဝင်ငွေ</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light shadow p-3">
                    <h4 class="text-danger">
                        <i class="bi bi-coin"></i> စုစုပေါင်း ကုန်ကျစရိတ်
                    </h4>
                    <p class="fs-4 fw-bold"><?php echo number_format($total_cost, 2); ?>ကျပ်</p>
                    <!-- Link to detailed cost page -->
                    <a href="/project/show_cost.php" class="btn btn-link">အသေးစိတ် ကုန်ကျစရိတ်</a>
                </div>
            </div>
        </div>

        <!-- Profit/Loss Message -->
        <div class="mt-4">
            <?php echo $profit_message; ?>
        </div>
       </div>
      </div>

       <!-- Bootstrap Icons -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

 </body>
</html>

