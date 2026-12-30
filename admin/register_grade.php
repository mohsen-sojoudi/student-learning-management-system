<?php
// core configuration
include_once "../config/core.php";
 
// include login checker
include_once "login_checker.php";

// get ID of the user to be read
$course_id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : die('ERROR: missing ID.');

// include classes
include_once '../config/database.php';
include_once '../objects/take.php';

// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$take = new Take($db);
 
// set ID property of user to be read
$take->course_id = $course_id;
$take->user_id = $user_id;

 
// read the details of user to be read
$take->readOne();
 
// set page header
$page_title = "ثبت نمره";

include_once "layout_head.php";
 
// include page header HTML
include_once "layout_head.php";
echo "<div class='right-button-margin'>";
    echo "<a href='read_user.php?id={$user_id}' class='btn btn-info pull-left'>
	<span class='	glyphicon glyphicon-list'></span>
	پرونده دانشجو</a>";
echo "</div>";
  
echo "<div class='panel-body'>";
echo "<div class='col-md-12'>";
 
		// if form was posted
if($_POST){
			
	// set values to object properties
	$take->activity=$_POST['activity'];
	$take->attendance=$_POST['attendance'];
	$take->practice=$_POST['practice'];
	$take->finals=$_POST['finals'];
	
		// update the user
		if($take->update()){
			echo "<div class='alert alert-info'>";
				echo "نمره با موفقیت در سیستم ثبت گردید.<b>
				<b><a href='{$home_url}admin/read_user.php?id={$user_id}' class='btn btn-success left-margin  btn-sm'>بازگشت</a></b>";
				echo "</div>";
			
			// empty posted values
			$_POST=array();
		}
	 
		else{
			echo "<div class='alert alert-danger' role='alert'>خطا در ثبت! مجدداً تلاش نمایید.</div>";
		}
	}		 

	?>
	<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id={$course_id}&user_id={$user_id}");?>" method='post' id='register'>
	 
		<table class='table table-responsive'>
	 
			<tr>
				<td class='width-30-percent'>فعالیت کلاسی (2 نمره)</td>
				<td><input type='number' name='activity'  max="2" step="0.01" class='form-control' required value="<?php echo $take->activity ?>" /></td>
			</tr>
	 
			<tr>
				<td>حضور و غیاب (3 نمره)</td>
				<td><input type='number' name='attendance' max="3" step="0.01" class='form-control' required value="<?php echo $take->attendance ?>" /></td>
			</tr>
	 
			<tr>
				<td>تمرین و پروژه (5 نمره)</td>
				<td><input type='number' name='practice'  max="5" step="0.01" class='form-control' required value="<?php echo $take->practice ?>" /></td>
			</tr>   
            
           	<tr>
				<td>پایان ترم (10 نمره)</td>
				<td><input type='number' name='finals'  max="10" step="0.01" class='form-control' required value="<?php echo $take->finals ?>" />
                </td>
			</tr>        
	 
			<tr>
				<td></td>
				<td>
					<button type="submit" class="btn btn-primary">
						<span class="glyphicon glyphicon-plus"></span> ثبت نمره
					</button>
				</td>
			</tr>
	 
		</table>
	</form>
	<?php
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>