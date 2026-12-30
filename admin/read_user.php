<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the user to be read
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
 
// include database and object files
include_once '../config/database.php';
include_once '../objects/user.php';
include_once '../objects/course.php';
include_once '../objects/take.php';

 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$user = new User($db);
$course = new Course($db);
$take = new Take($db);
 
// set ID property of user to be read
$user->id = $id;

 
// read the details of user to be read
$user->readOne();

// set page headers
$page_title = "اطلاعات دانشجو";
include_once "layout_head.php";

echo "<div class='right-button-margin'>";
    echo "<a href='read_users.php' class='btn btn-primary pull-left'>
	<span class='	glyphicon glyphicon-list'></span>
	لیست دانشجویان</a>";
echo "</div>";
 
// HTML table for displaying a user details
echo "<table class='table table-hover table-responsive table-bordered'>";

    echo "<tr class='active'>";
        echo "<th>نام</th>";
	    echo "<th>نام خانوادگی</th>";
        echo "<th>شماره دانشجویی</th>";
        echo "<th>شماره تماس</th>";
        echo "<th>تاریخ ثبت نام</th>";
    echo "</tr>";
 
    echo "<tr>";
        echo "<td>{$user->firstname}</td>";
        echo "<td>{$user->lastname}</td>";
        echo "<td>{$user->email}</td>";
        echo "<td>{$user->contact_number}</td>";
        echo "<td>{$user->created}</td>";
    echo "</tr>";
 
echo "</table>";

	// set ID property of user to be read
	$take->user_id = $id;
	// read all users from the database
	$stmt = $take->readAll($from_record_num, $records_per_page);

	// count retrieved users
	$num = $stmt->rowCount(); 
	
// include users table HTML template
include_once "read_take_template.php";
 

// set footer
include_once "layout_foot.php";
?>