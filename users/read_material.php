<?php
 

// include classes
include_once 'config/database.php';
include_once 'objects/material.php';
include_once 'objects/course.php';
include_once 'objects/take.php';

// get database connection
$database = new Database();
$db = $database->getConnection();
 
// initialize objects
$material = new Material($db);
$course = new Course($db);
$take = new Take($db);

// set ID property of user to be read
$take->user_id  = $_SESSION['user_id'];
// set page title
$page_title = "جزوات";
 
 	// include page header HTML
	include_once "layout_head.php"; 

    // read all users from the database
    $stmt = $take->readAllMat();

	$num = $stmt -> rowCount();
 
    // include users table HTML template
    include_once "read_materials_template.php";
 
?>