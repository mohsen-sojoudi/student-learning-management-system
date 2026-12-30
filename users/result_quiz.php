<?php
// get database connection
$database = new Database();
$db = $database->getConnection();

$quiz = new Quiz($db);

// assign course id
$quiz->user_id = $_POST['userid'];
$courseid = $_POST['courseid'];
$testid = $_POST['testid'];

// read quiz questions
$stmt = $quiz->readwithUser($courseid , $testid);

// calculate mark
	$count = 1; $mark = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
		extract($row);
        $ans ='ans'.$count;
		if($_POST[$ans] == $ans0)
			$mark++;
		$count++;
	}
$quiz->updateMark($mark,$courseid);
	
?>