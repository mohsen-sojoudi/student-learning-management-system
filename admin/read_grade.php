<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the course to be read
$course_id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing course ID.');
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : die('ERROR: missing user ID.');
 
// include database and object files
include_once '../config/database.php';
include_once '../objects/take.php';
include_once '../objects/course.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$take = new Take($db);
$course = new Course($db);
 
// set ID property of course to be read
$take->course_id = $course_id;
$take->user_id = $user_id;
 
// read the details of course to be read
$take->readOne();

// set page headers
$page_title = "نمره درس";
include_once "layout_head.php";

echo "<div class='right-button-margin'>";
    echo "<a href='read_user.php?id={$user_id}' class='btn btn-info pull-left'>
	<span class='glyphicon glyphicon-list'></span>
	پرونده دانشجو</a>";
echo "</div>";
 
// HTML table for displaying a course details
echo "<table id='example' class='table table-hover table-responsive table-bordered'>";
 
    echo "<tr class='active'>";
        echo "<th>نام درس</th>";
		$course->id = $course_id;
		$course->readName();
		echo "<th>{$course->course_name}</th>";
    echo "</tr>";
 
    echo "<tr>";
        echo "<td>فعالیت کلاسی (2 نمره)</td>";
        echo "<td>{$take->activity}</td>";
    echo "</tr>";
 
    echo "<tr>";
        echo "<td>حضور و غیاب (3 نمره)</td>";
        echo "<td>{$take->attendance}</td>";
    echo "</tr>";

    echo "<tr>";
        echo "<td>تمرین و پروژه (5 نمره)</td>";
        echo "<td>{$take->practice}</td>";
    echo "</tr>";
	
    echo "<tr>";
        echo "<td>پایان ترم (10 نمره)</td>";
        echo "<td>{$take->finals}</td>";
    echo "</tr>";
	
	    echo "<tr class='success'>";
        echo "<th>جمع کل</th>";
        echo "<th>{$take->total}</th>";
    echo "</tr>";

 
echo "</table>";

// set footer
include_once "layout_foot.php";
?>