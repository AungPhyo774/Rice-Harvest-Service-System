<?php
include "header.php";
require "db.php";
$con = Database::getConnection();
$price = $message = "";

$sql = "SELECT * FROM acre_price LIMIT 1";
$result = $con->query($sql);
if ($row = $result->fetch_assoc()) {
    $price = $row['price'];
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $change_price = $_POST['price'];
    $sql = "UPDATE acre_price SET price=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $change_price);
    if ($stmt->execute()) {
        $message = "ဈေးနှုန်ပြောင်းလဲမှု အောင်မြင်ပါသည်။";
        $price = $change_price;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Update</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h3><i class="fas fa-money-bill-wave"></i> တစ်ဧက စပါးရိတ်သိမ်းမှု ဈေးနှုန်း ပြောင်းလဲခြင်း</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($message)) : ?>
                    <div class="alert alert-success text-center" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label for="price" class="form-label"><i class="fas fa-tag"></i> ဈေးနှုန်း</label>
                        <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($price); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-edit"></i> ပြောင်းမည်
                    </button>
                </form>
            </div>
        </div>
    </div>
   
</body>
</html>