<?php 
require_once "db.php";
$con = Database::getConnection();
$errorMessage = "";
$successMessage = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $village = trim($_POST["village"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    
    if ($password !== $confirm_password) {
        $errorMessage = "Passwords do not match.";
    } else {
        
        $sql = "SELECT * FROM farmer WHERE email=? OR phone_number=?";
        $stat = $con->prepare($sql);
        $stat->bind_param("ss", $email, $phone);
        $stat->execute();
        $result = $stat->get_result();
        
        if ($result->fetch_assoc()) {
            
            $errorMessage = "အသုံးပြုသူရှိနှင့် ပြီးပါပြီ။";
        } else {
            
            $sql = "INSERT INTO farmer (farmer_name, email, phone_number, village_name, password,status) VALUES ('$name','$email', '$phone', '$village', '$password',0)";
            $result = $con->query($sql);
            
            
            if ($result) {
                $successMessage = "အကောင့်ဖွင့်ခြင်း အောင်မြင်ပါသည်။ယခု Login ဝင်နိုင်ပါပြီ။";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
       body {
    background-color: rgb(133, 177, 222);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 7px;
    background-image: url("photo22.jpg");
    background-repeat: no-repeat;
    background-position: fixed;
    background-size: cover;
    }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 20px;
            height:725px;
            
        }
        .form-label {
            font-weight: 500;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .text-center a {
            color: #007bff;
            text-decoration: none;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2 class="text-center text-dark">Farmer Sign Up</h2>
        
        <!-- Error Message -->
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger text-center">
                <strong><?php echo htmlspecialchars($errorMessage); ?></strong>
            </div>
        <?php endif; ?>
        
        <!-- Success Message -->
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success text-center">
                <strong><?php echo htmlspecialchars($successMessage); ?></strong>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div class="mb-2">
                <label class="form-label">အမည်</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="mb-2">
                <label class="form-label">အီးမေးလ်</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="mb-2">
                <label class="form-label">ဖုန်းနံပါတ်</label>
                <input type="text" class="form-control" name="phone" required>
            </div>
            <div class="mb-2">
                <label class="form-label">နေရာဒေသ</label>
                <input type="text" class="form-control" name="village" required>
            </div>
            <div class="mb-2">
                <label class="form-label">စကားဝှက်</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <div class="mb-2">
                <label class="form-label">စကားဝှက်အတည်ပြုပါ</label>
                <input type="password" class="form-control" name="confirm_password" required>
            </div>

            <!-- reCAPTCHA Widget -->
            <div class="mb-3 d-flex justify-content-center">
                <div class="g-recaptcha" data-sitekey="6LcJvtcqAAAAALHG0ukWTtkP9V4WCbewex3twEm7"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
        </form>

        <p class="mt-3 text-center">သင့်မှာအကောင့်တစ်ခုရှိပြီးပြီလား? <a href="/project/farmer_login.php">Login here</a>.</p>
    </div>
</body>
</html>
