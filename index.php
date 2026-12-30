<?php



























// core configuration
include_once "config/core.php";

// set page title
$page_title="آخرین رویدادها";	
 
// include login checker
$require_login=true;
include_once "./users/login_checker.php";
 
// include page header HTML
include_once 'users/layout_head.php';
 
echo "<div class='panel-body'>";
echo "<div class='col-md-12'>";
 
// to prevent undefined index notice
$action = isset($_GET['action']) ? $_GET['action'] : "";
 
    // if login was successful
    if($action=='login_success'){
 		include_once 'users/read_material.php';
    }
    // if user is already logged in, shown when user tries to access the login page
    else if($action=='logged_as_admin'){
        echo "<div class='alert alert-info'>";
            echo "<strong>استاد گرامی، خوش آمدید.</strong>";
        echo "</div>";
    }else{
 		include_once 'users/read_material.php';
 }
echo "</div>";
 
// footer HTML and JavaScript codes
include 'users/layout_foot.php';
?>