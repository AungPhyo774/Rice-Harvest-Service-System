<?php
include "header.php";
require "db.php";
$con = Database::getConnection();
$acre = $message = "";

$sql = "SELECT * FROM acre LIMIT 1";
$result = $con->query($sql);
if ($row = $result->fetch_assoc()) {
    $acre = $row['acre'];
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $change_acre = $_POST['acre'];
    $sql = "UPDATE acre SET acre=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $change_acre);
    if ($stmt->execute()) {
        $message = "ဧက ပြောင်းလဲမှု အောင်မြင်ပါသည်။";
        $acre = $change_acre;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acre Update</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-lg">
            <div class="card-header bg-success text-white text-center">
                <h3><i class="fas fa-seedling"></i> တစ်နေ့တွင် ရိတ်ပေးနိုင်သောဧက ပြောင်းလဲခြင်း</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($message)) : ?>
                    <div class="alert alert-success text-center" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label for="acre" class="form-label"><i class="fas fa-ruler-combined"></i> ဧက</label>
                        <input type="text" name="acre" class="form-control" value="<?php echo htmlspecialchars($acre); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-edit"></i> ပြောင်းမည်
                    </button>
                </form>
            </div>
        </div>
    </div>
   
</body>
</html>
