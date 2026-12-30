<!DOCTYPE html>
<html lang="en">
<head>
 
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
 
    <!-- set the page title, for seo purposes too -->
    <title><?php echo isset($page_title) ? strip_tags($page_title) : "مدیریت سیستم"; ?></title>
 
    <!-- Bootstrap CSS -->
    <link href="<?php echo $home_url . "/libs/css/bootstrap.min.css" ?>" rel="stylesheet" media="screen" />
    <link href="<?php echo $home_url . "/libs/css/bootstrap-rtl.min.css" ?>" rel="stylesheet" media="screen" />
    <link href="<?php echo $home_url . "/libs/css/jquery.dataTables.min.css" ?>" rel="stylesheet" media="screen" />
 
    <!-- admin custom CSS -->
    <link href="<?php echo $home_url . "/libs/css/student.css" ?>" rel="stylesheet" />
    
    
 
</head>
<body>
 
    <!-- include the navigation bar -->
    
    <?php 
	if(isset($_SESSION['logged_in']) && $_SESSION['logged_in']==true && $_SESSION['access_level']=='Student')
		include_once 'navigation.php'; 
	?>
 
    <!-- container -->
    <div class="container">
 
        <?php
        // if given page title is 'Login', do not display the title
        if($page_title!="ورود"){
        ?>
        <!-- display page title -->
        <div class="col-md-12">
			<div class="panel panel-primary">
            <div class="panel-heading">
                <h3><?php echo isset($page_title) ? $page_title : "عدم دسترسی"; ?></h3>
            </div>
		<div class='panel-body'>
			<div class='col-md-12'>
        <?php
        }
        ?>