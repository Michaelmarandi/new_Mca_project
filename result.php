<?php
include "db.php";

$type = $_GET['type'];

if($type == "full"){
  $query = "SELECT * FROM questions ORDER BY RAND() LIMIT 50";
}
else{
  $query = "SELECT * FROM questions WHERE category='$type' ORDER BY RAND() LIMIT 25";
}

$result = mysqli_query($conn,$query);

$questions = [];

while($row = mysqli_fetch_assoc($result)){
  $questions[] = $row;
}

echo json_encode($questions);
?>