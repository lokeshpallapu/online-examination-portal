<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit_exam'])){
    $score = 0;

    $questions = $conn->query("SELECT * FROM questions");

    while($row = $questions->fetch_assoc()){
        $qid = $row['id'];
        if(isset($_POST['answer_'.$qid])){
            if($_POST['answer_'.$qid] == $row['answer']){
                $score++;
            }
        }
    }

    $student_id = $_SESSION['student_id'];
    $conn->query("INSERT INTO results (student_id, score, exam_date) VALUES ('$student_id','$score',NOW())");

    header("Location: result.php?score=$score");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Exam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Poppins',sans-serif;
    background:#eef2f7;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="card shadow p-4">
<h4 class="mb-4">Exam Questions</h4>

<form method="post">

<?php
$questions = $conn->query("SELECT * FROM questions");
while($row = $questions->fetch_assoc()){
?>

<div class="mb-4">
    <strong><?php echo $row['question']; ?></strong><br>

    <input type="radio" name="answer_<?php echo $row['id']; ?>" value="1"> <?php echo $row['option1']; ?><br>
    <input type="radio" name="answer_<?php echo $row['id']; ?>" value="2"> <?php echo $row['option2']; ?><br>
    <input type="radio" name="answer_<?php echo $row['id']; ?>" value="3"> <?php echo $row['option3']; ?><br>
    <input type="radio" name="answer_<?php echo $row['id']; ?>" value="4"> <?php echo $row['option4']; ?><br>
</div>

<?php } ?>

<button type="submit" name="submit_exam" class="btn btn-primary">
Submit Exam
</button>

</form>
</div>
</div>

</body>
</html>