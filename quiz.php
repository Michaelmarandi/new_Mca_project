<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;

    $sql = "SELECT * FROM questions";
    $result = $conn->query($sql);
    $total = $result->num_rows;

    while($row = $result->fetch_assoc()) {
        $qid = $row['id'];
        $correct = $row['correct_answer'];

        if(isset($_POST["q$qid"])) {
            if($_POST["q$qid"] == $correct) {
                $score++;
            }
        }
    }

    $wrong = $total - $score;
    $percentage = ($score / $total) * 100;

    echo "<link rel='stylesheet' href='style.css'>";
    echo "<div class='header'>MCQ Online Test</div>";
    echo "<div class='result-box'>";
    echo "<h2>Result</h2>";
    echo "<p>Total Questions: $total</p>";
    echo "<p>Correct: $score</p>";
    echo "<p>Wrong: $wrong</p>";
    echo "<p>Percentage: ".round($percentage,2)."%</p>";
    echo "<a href='quiz.php'>Try Again</a>";
    echo "</div>";

    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    MCQ Online Test
    <div class="timer" id="timer">Time Left: 60s</div>
</div>

<div class="container">
<form method="post">

<?php
$sql = "SELECT * FROM questions";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo "<div class='question-box'>";
    echo "<h3>".$row['question']."</h3>";

    echo "<label class='option'><input type='radio' name='q".$row['id']."' value='".$row['option1']."'> ".$row['option1']."</label>";
    echo "<label class='option'><input type='radio' name='q".$row['id']."' value='".$row['option2']."'> ".$row['option2']."</label>";
    echo "<label class='option'><input type='radio' name='q".$row['id']."' value='".$row['option3']."'> ".$row['option3']."</label>";
    echo "<label class='option'><input type='radio' name='q".$row['id']."' value='".$row['option4']."'> ".$row['option4']."</label>";

    echo "</div>";
}
?>

<input type="submit" value="Submit Exam" class="submit-btn">

</form>
</div>

<script>
let timeLeft = 300; // ⏱ 5 minutes (300 seconds)

let timer = setInterval(function() {

    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;

    // Format like 05:09
    if (seconds < 10) {
        seconds = "0" + seconds;
    }

    document.getElementById("timer").innerHTML = 
        "Time Left: " + minutes + ":" + seconds;

    timeLeft--;

    if (timeLeft < 0) {
        clearInterval(timer);
        alert("Time's up! Submitting exam...");
        document.querySelector("form").submit();
    }

}, 1000);

</script>
</body>
</html>