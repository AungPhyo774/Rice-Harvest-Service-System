<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice Harvest Service System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: rgb(94, 230, 9);


        }

        .navbar-custom {
            background: linear-gradient(45deg, #17ca47, #56e6dc);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .navbar-custom .nav-link {
            color: #1b1b21 !important;
            font-weight: bold;
            position: relative;
            overflow: hidden;
        }

        .navbar-custom .nav-link::before {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: #e4d023;
            transition: width 0.3s ease-in-out, left 0.3s ease-in-out;
        }

        .navbar-custom .nav-link:hover::before {
            width: 100%;
            left: 0;
        }

        .navbar-custom .nav-link:hover {
            color:rgb(228, 35, 38) !important;
        }

        .bubble {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 25px;
            background: linear-gradient(135deg, #17ca47, #56e6dc);
            color: white !important;
            font-weight: bold;
            transition: background 0.3s ease-in-out, transform 0.3s ease-in-out;
        }

        .bubble:hover {
            background: linear-gradient(135deg, #56e6dc, #17ca47);
            transform: scale(1.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1b1b21 !important;
            transition: color 0.3s ease-in-out;
        }

        .navbar-brand::before {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color:rgb(228, 35, 112);
            transition: width 0.3s ease-in-out, left 0.3s ease-in-out;
        }

        .navbar-brand:hover::before {
            width: 100%;
            left: 0;
        }

        .navbar-brand:hover {
            color:rgb(228, 35, 51) !important;
        }
    </style>
</head>

<body>
    <video class="video-background" autoplay loop muted>
        <source src="smn.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container">
                <a class="navbar-brand" href="#">စပါးရိတ်သိမ်းခြင်း ဝန်ဆောင်မှုစနစ်</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link bubble" href="/project/farmer_signup.php">လယ်သမား</a>
                        </li>
                        <li class="nav-item"><a class="nav-link bubble" href="/project/reaper_login.php">စပါးရိတ်သိမ်းသူ</a>
                        </li>
                        <li class="nav-item"><a class="nav-link bubble" href="/project/driver_signup.php">ကားသမား</a></li>
                      
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>