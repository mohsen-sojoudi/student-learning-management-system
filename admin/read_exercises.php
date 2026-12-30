<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/exercise.php';
include_once '../objects/user.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// initialize objects
$exercise = new Exercise($db);
$user = new User($db);

// set page title
$page_title = "تمرین ها";
 
// include page header HTML
include_once "layout_head.php";
 
    // read all users from the database
    $stmt = $exercise->readAll($from_record_num, $records_per_page);
 
    // count retrieved users
    $num = $stmt->rowCount();

    // to identify page for paging
    $page_url="read_exercises.php?";
 
    // include users table HTML template
    include_once "read_exercises_template.php";
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>