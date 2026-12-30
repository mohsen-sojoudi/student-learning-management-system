<?php

// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";
 
// set page title
$page_title="سیستم مدیریت دانشجویان";
 
// include page header HTML
include 'layout_head.php';
 
    echo "<div class='panel-body'>";
echo "<div class='col-md-12'>";
 
        // get parameter values, and to prevent undefined index notice
        $action = isset($_GET['action']) ? $_GET['action'] : "";
 
        // tell the user he's already logged in
        if($action=='already_logged_in'){
            echo "<div class='alert alert-info'>";
	            echo "<strong>شما به سیستم وارد شده اید.</strong>";
            echo "</div>";
        }
 
        else if($action=='logged_in_as_admin'){
            echo "<div class='alert alert-info'>";
                echo "<strong>شما</strong> به عنوان مدیر وارد سیستم شده اید.";
            echo "</div>";
        }
 ?>
<div class='alert alert-info'>به سیستم مدیریت دانشجویان خوش آمدید.</div>
<article id="mainContent">
	<div id="cPanel" class="cPanel">	
		<a href="register.php" class="btn btn-primary btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>ثبت نام دانشجو</a>
		
		<a href="read_users.php" class="btn btn-primary btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>لیست دانشجویان</a>
		
		<a href="read_users.php" class="btn btn-primary btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>پذیرش دانشجویان</a>
		
		<a href="register_course.php" class="btn btn-success btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>ثبت درس</a>
		
		<a href="read_courses.php" class="btn btn-success btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>لیست دروس</a>
		
		<a href="read_quizes.php" class="btn btn-warning btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>لیست آزمون ها</a>
		
		<a href="register_material.php" class="btn btn-info btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>ثبت جزوه</a>
		
		<a href="read_materials.php" class="btn btn-info btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>لیست جزوات</a>
		
		<a href="register_exercise.php?id=<?php echo $_SESSION['user_id'] ?>" class="btn btn-danger btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>ثبت تمرین</a>
		
		<a href="read_exercises.php" class="btn btn-danger btn-lg" role="button">
		<span class="glyphicon glyphicon-user"></span><br>لیست تمرین ها</a>
	</div>
<?php
// include page footer HTML
include_once 'layout_foot.php';
?>