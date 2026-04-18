<?php
include 'db.php';

if(isset($_POST['submit'])) {
    $q = $_POST['question'];
    $o1 = $_POST['opt1'];
    $o2 = $_POST['opt2'];
    $o3 = $_POST['opt3'];
    $o4 = $_POST['opt4'];
    $correct = $_POST['correct'];

    $sql = "INSERT INTO questions (question, option1, option2, option3, option4, correct_answer)
            VALUES ('$q', '$o1', '$o2', '$o3', '$o4', '$correct')";

    if($conn->query($sql) === TRUE) {
        echo "Question added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
</head>
<body>

<h2>Add New Question</h2>

<form method="post">
    Question: <br>
    <textarea name="question" required></textarea><br><br>

    Option 1: <input type="text" name="opt1" required><br>
    Option 2: <input type="text" name="opt2" required><br>
    Option 3: <input type="text" name="opt3" required><br>
    Option 4: <input type="text" name="opt4" required><br><br>

    Correct Answer:
    <input type="text" name="correct" required><br><br>

    <input type="submit" name="submit" value="Add Question">
</form>

</body>
</html>