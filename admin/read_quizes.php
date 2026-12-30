<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/quiz.php';


 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// initialize objects
$quiz = new Quiz($db);

// set page title
$page_title = "آزمون ها";
 
// include page header HTML
include_once "layout_head.php";
 

	// read all users from the database
    $stmt = $quiz->readAll();
 
    
    // count retrieved users
    $num = $stmt->rowCount();
 
    // include users table HTML template
    include_once "read_quizes_template.php";
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>