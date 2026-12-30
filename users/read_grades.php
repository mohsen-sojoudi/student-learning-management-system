<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/take.php';
include_once '../objects/user.php';
include_once '../objects/course.php';
include_once '../objects/quiz.php';

if(isset($_POST['quizSubmit']))
	include_once "result_quiz.php";
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// initialize objects
$take = new Take($db);
$user = new User($db);
$course = new Course($db);
 
// set ID property of user to be read
$take->user_id  = $_SESSION['user_id'];
// set page title
$page_title = "نمرات";
 
// include page header HTML
include_once "layout_head.php";
 
    // read all users from the database
    $stmt = $take->readAllGradeOne($from_record_num, $records_per_page);
 
    // count retrieved users
    $num = $stmt->rowCount();
	
    // to identify page for paging
    $page_url="read_grades.php?";
 
    // include users table HTML template
    include_once "read_grade_template.php";
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>