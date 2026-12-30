<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/material.php';
include_once '../objects/course.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// initialize objects
$material = new Material($db);
$course = new Course($db);

// set page title
$page_title = "جزوات";
 
// include page header HTML
include_once "layout_head.php";
 
    // read all users from the database
    $stmt = $material->readAll();
 
    // count retrieved users
    $num = $stmt->rowCount();

    // to identify page for paging
    $page_url="read_materials.php?";
 
    // include users table HTML template
    include_once "read_materials_template.php";
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>