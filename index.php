<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>College Online Exam Portal</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    min-height:100vh;
    color:white;
}

.navbar{
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(10px);
}

.hero{
    height: 90vh;
}

.portal-card{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    border-radius:20px;
    padding:50px;
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
}

.btn-custom{
    padding:12px 30px;
    font-weight:600;
    border-radius:30px;
}

.footer{
    background: rgba(0,0,0,0.6);
    padding:15px;
    text-align:center;
    font-size:14px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">🎓 College Exam Portal</span>
    </div>
</nav>

<!-- Hero Section -->
<div class="container hero d-flex align-items-center justify-content-center">

    <div class="portal-card text-center">

        <h1 class="display-4 fw-bold mb-3">
            Online Examination System
        </h1>

        <p class="lead mb-4">
            VEL-TECH UNIVERSITY CHENNAI
        </p>

        <div>
            <a href="register.php" class="btn btn-success btn-custom me-3">
                Register
            </a>

            <a href="login.php" class="btn btn-primary btn-custom">
                Student Login
            </a>
        </div>

    </div>

</div>

<!-- Footer -->
<div class="footer">
    © <?php echo date("Y"); ?> College Examination System | All Rights Reserved
</div>

</body>
</html>