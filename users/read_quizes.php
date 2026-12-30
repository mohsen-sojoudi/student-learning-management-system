<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/quiz.php';

$user_id = $_SESSION['user_id'];

 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// initialize objects
$quiz = new quiz($db);

$quiz->user_id = $user_id;

// set page title
$page_title = "آزمون ها";
 
	// include page header HTML
	include_once "layout_head.php"; 

    // read all users from the database
    $stmt = $quiz->readOneQuiz();

	$num = $stmt -> rowCount();
    // to identify page for paging
    $page_url="read_quizes.php?";
 
    // include users table HTML template
    include_once "read_quizes_template.php";
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>