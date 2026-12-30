<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/material.php';
include_once '../objects/course.php';

$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');

 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// initialize objects
$material = new Material($db);
$course = new Course($db);

// set ID property of user to be read
$material->course_id = $id;
// set page title
$page_title = "جزوات";
 
// include page header HTML
include_once "layout_head.php";
 
    // read all users from the database
    $stmt = $material->readOne();

	$num = $stmt -> rowCount();

 
    // include users table HTML template
    include_once "read_materials_template.php";
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>