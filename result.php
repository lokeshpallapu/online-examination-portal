<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$score = $_GET['score'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f4f6f9;
}
</style>
</head>

<body>

<div class="container mt-5">
    <div class="card shadow text-center p-5">
        <h2>Your Score</h2>
        <h1 class="display-3 text-success"><?php echo $score; ?></h1>
        <a href="dashboard.php" class="btn btn-primary mt-3">
            Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>