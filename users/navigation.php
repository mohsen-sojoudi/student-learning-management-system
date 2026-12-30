<!-- navbar -->
<div class="navbar navbar-default navbar-static-top" role="navigation">
    <div class="container-fluid">
 
        <div class="navbar-header">
            <!-- to enable navigation dropdown when viewed in mobile device -->
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            </button>
 
            <!-- Change "Your Site" to your site name -->
            <a class="navbar-brand" href="<?php echo $home_url; ?>">دانشجویان</a>
        </div>
 
        <div class="navbar-collapse collapse">
            <ul class="nav navbar-nav">
                <!-- link to the "Cart" page, highlight if current page is cart.php -->
                <li <?php echo $page_title=="تمرین ها" ? "class='active'" : ""; ?>>
                    <a href="<?php echo $home_url; ?>users/read_exercise.php">تمرین ها</a>
                </li>
                <li <?php echo $page_title=="نمرات" ? "class='active'" : ""; ?>>
                    <a href="<?php echo $home_url; ?>users/read_grades.php">نمرات</a>
                </li>
                <li <?php echo $page_title=="آزمون ها" ? "class='active'" : ""; ?>>
                    <a href="<?php echo $home_url; ?>users/read_quizes.php">آزمون ها</a>
                </li>
            </ul>
 
            <?php
            // check if users / customer was logged in
			// if user was logged in, show "ویرایش پروفایل", "سفارشات" and "خروج" options
			if(isset($_SESSION['logged_in']) && $_SESSION['logged_in']==true && $_SESSION['access_level']=='Student'){
			?>
			<ul class="nav navbar-nav navbar-left">
				<li>
					<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
						<span class="glyphicon glyphicon-user" aria-hidden="true"></span>
						&nbsp;&nbsp;<?php echo $_SESSION['firstname'].' '.$_SESSION['lastname']; ?>
						&nbsp;&nbsp;<span class="caret"></span>
					</a>
					<ul class="dropdown-menu pull-right" role="menu">
						<li><a href="<?php echo $home_url; ?>users/update_user.php">پروفایل<span class="glyphicon glyphicon-record pull-left"></span></a></li>
						<li><a href="<?php echo $home_url; ?>users/logout.php">خروج<span class="glyphicon glyphicon-log-out pull-left"></span></a></li>
					</ul>
				</li>
			</ul>
			<?php
			}
			 // if user was not logged in, show the "login" and "register" options
			else{
			?>
			<ul class="nav navbar-nav navbar-left">
				<li <?php echo $page_title=="ورود" ? "class='active'" : ""; ?>>
					<a href="<?php echo $home_url; ?>users/login">
						<span class="glyphicon glyphicon-log-in"></span> ورود
					</a>
				</li>
			</ul>
			<?php
			} 
            ?>
             
        </div><!--/.nav-collapse -->
 
    </div>
</div>
<!-- /navbar -->