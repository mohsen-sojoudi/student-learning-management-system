<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the quiz to be read
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
$courseid = isset($_GET['courseid']) ? $_GET['courseid'] : die('ERROR: missing course_id.');
$act = isset($_GET['act']) ? $_GET['act'] : -1;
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

// Check for activation quiz
if($act == 1)
	$quiz->actQuiz(1);
else	 
	$quiz->actQuiz(0);
// read the details of quiz to be read
$stmt = $quiz->readOne();
$num = $stmt->rowCount();

// set page headers
$page_title = "سوالات ازمون";
include_once "layout_head.php";

echo "<div class='right-button-margin'>";
    echo "<a href='read_quizes.php' class='btn btn-primary pull-left'  >
	<span class='glyphicon glyphicon-list'></span>
	لیست آزمون ها</a>
	<a href='read_quiz.php?id={$id}&courseid={$courseid}&act=1' class='btn btn-success pull-left' style='margin-left:2px'>
	<span class='glyphicon glyphicon-ok'></span> 
	فعال سازی</a>
	<a href='read_quiz.php?id={$id}&courseid={$courseid}&act=0' class='btn btn-danger pull-left' style='margin-left:2px'>
	<span class='glyphicon glyphicon-remove'></span>
	غیرفعال سازی</a>";
echo "</div>";

if($num>0){
	$count=1;
// HTML table for displaying a quiz details
echo "<table id='example' class='table table-hover table-responsive table-bordered'>";
 	    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
			echo "<tr class='active'>";
				echo "<th>سوال({$count})</th>";
				echo "<td>{$question}</td>";
				echo "<th style='color:red;'>پاسخ: {$ans0}</th>";
				echo "<td><a href='update_quiz.php?id={$quiz_id}' class='btn btn-info left-margin  btn-sm'>
					<span class='glyphicon glyphicon-edit'></span> ویرایش سوال</a></td>";
			echo "</tr>";
		 
			echo "<tr>";
				echo "<th>گزینه اول</th>";
				echo "<td>{$ans1}</td>";
				echo "<th>گزینه دوم</th>";
				echo "<td>{$ans2}</td>";
			echo "</tr>";
		
			echo "<tr>";
				echo "<th>گزینه سوم</th>";
				echo "<td>{$ans3}</td>";
				echo "<th>گزینه چهارم</th>";
				echo "<td>{$ans4}</td>";
			echo "</tr>";
		$count++;
				}
	echo "</table>";
}

// set footer
include_once "layout_foot.php";
?>