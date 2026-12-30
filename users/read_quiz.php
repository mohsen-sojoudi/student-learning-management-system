<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the quiz to be read
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
$courseid = isset($_GET['courseid']) ? $_GET['courseid'] : die('ERROR: missing course_id.');

//get quiz activation

 
// include database and object files
include_once '../config/database.php';
include_once '../objects/quiz.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$quiz = new quiz($db);
 
// set ID property of quiz to be read
$quiz->course_id = $courseid;
$quiz->test_id = $id;


// read the details of quiz to be read
$stmt = $quiz->readOne();
$num = $stmt->rowCount();

// set page headers
$page_title = "آزمون";
include_once "layout_head.php";

if($num>0){
	$count=1;
// HTML table for displaying a quiz details

echo "<form action='read_grades.php' method='post' id='result'>";
echo "<table id='example' class='table table-hover table-responsive table-bordered'>";
 	    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
			echo "<tr class='active'>";
				echo "<th>سوال({$count})</th>";
				echo "<td colspan='4'>{$question}</td>";
			echo "</tr>";
		 
			echo "<tr>";
				echo "<th><input name='ans{$count}' type='radio' value='1' required /></th>";
				echo "<td>{$ans1}</td>";
				echo "<th><input name='ans{$count}' type='radio' value='2' /></th>";
				echo "<td>{$ans2}</td>";
			echo "</tr>";
		
			echo "<tr>";
				echo "<th><input name='ans{$count}' type='radio' value='3' /></th>";
				echo "<td>{$ans3}</td>";
				echo "<th><input name='ans{$count}' type='radio' value='4' /></th>";
				echo "<td>{$ans4}</td>";
			echo "</tr>";
		$count++;
				}
	echo "<tr><td colspan='4'>
			<input name='courseid' type='hidden' value='{$courseid}'/>
			<input name='testid' type='hidden' value='{$id}'/>
			<input name='userid' type='hidden' value='{$_SESSION['user_id']}'/>
			<input name='quizSubmit' type='submit' value='ثبت پاسخ' class='btn btn-block btn-success' />
		  </td></tr>";
	echo "</table></form>";
}

include_once "layout_foot.php";
?>