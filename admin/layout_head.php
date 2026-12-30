<?php
// check if logged in as admin
include_once "login_checker.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
 
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
 
    <title><?php echo isset($page_title) ? strip_tags($page_title) : "مدیریت سیستم"; ?></title>
 
    <!-- Bootstrap CSS -->
    <link href="<?php echo $home_url . "libs/css/bootstrap.min.css" ?>" rel="stylesheet" media="screen" />
    <link href="<?php echo $home_url . "libs/css/bootstrap-rtl.min.css" ?>" rel="stylesheet" media="screen" />
    <link href="<?php echo $home_url . "libs/css/jquery.dataTables.min.css" ?>" rel="stylesheet" media="screen" />
	
 
    <!-- admin custom CSS -->
    <link href="<?php echo $home_url . "libs/css/admin.css" ?>" rel="stylesheet" />
 
</head>
<body>
 
    <?php
    // include top navigation bar
    include_once "navigation.php";
    ?>
 
    <!-- container -->
    <div class="container">
 
        <!-- display page title -->
        <div class="col-md-12">
			<div class="panel panel-primary">
            <div class="panel-heading">
                <h3><?php echo isset($page_title) ? $page_title : "عدم دسترسی"; ?></h3>
            </div>
		<div class='panel-body'>
			<div class='col-md-12'>