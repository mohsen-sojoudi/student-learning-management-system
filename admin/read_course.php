<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the course to be read
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
 
// include database and object files
include_once '../config/database.php';
include_once '../objects/course.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$course = new Course($db);
 
// set ID property of course to be read
$course->course_id = $id;
 
// read the details of course to be read
$course->readOne();

// set page headers
$page_title = "اطلاعات درس";
include_once "layout_head.php";

echo "<div class='right-button-margin'>";
    echo "<a href='read_courses.php' class='btn btn-primary pull-left'>
	<span class='	glyphicon glyphicon-list'></span>
	لیست دورس</a>";
echo "</div>";
 
// HTML table for displaying a course details
echo "<table id='example' class='table table-hover table-responsive table-bordered'>";
 
    echo "<tr class='active'>";
        echo "<th>نام درس</th>";
        echo "<td>{$course->course_name}</td>";
    echo "</tr>";
 
    echo "<tr>";
        echo "<th>ترم تحصیلی</th>";
        echo "<td>{$course->course_term}</td>";
    echo "</tr>";
 
    echo "<tr>";
        echo "<th>کد درس</th>";
        echo "<td>{$course->course_code}</td>";
    echo "</tr>";

 
echo "</table>";

// set footer
include_once "layout_foot.php";
?>