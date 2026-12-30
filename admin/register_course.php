<?php
// core configuration
include_once "../config/core.php";
 
// set page title
$page_title = "ثبت درس";
 
// include login checker
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/course.php';
 
// include page header HTML
include_once "layout_head.php";
 
		// if form was posted
		if($_POST){
		 
			// get database connection
			$database = new Database();
			$db = $database->getConnection();
		 
			// initialize objects
			$course = new Course($db);
		 
			// set course email to detect if it already exists
			$course->course_code=$_POST['course_code'];
		 
			// check if email already exists
			if($course->courseExists()){
				echo "<div class='alert alert-danger'>";
					echo "درس مورد نظر در سیستم موجود است. لطفاً مجددا تلاش نمایید!";
				echo "</div>";
			}
		 
			else{
			
			// set values to object properties
			$course->course_name=$_POST['course_name'];
			$course->course_term=$_POST['course_term'];
			$course->course_code=$_POST['course_code'];
			 
			// create the course
			if($course->create()){
			 
				echo "<div class='alert alert-info'>";
					echo "درس با موفقیت در سیستم ثبت گردید.<b><a href='{$home_url}admin/read_courses.php' class='btn btn-success left-margin  btn-sm'>لیست دروس</a></b>";
				echo "</div>";
			 
				// empty posted values
				$_POST=array();
			 
			}else{
				echo "<div class='alert alert-danger' role='alert'>خطا در ثبت! مجدداً تلاش نمایید.</div>";
			}
		}
	}
	?>
	<form action='register_course.php' method='post' id='register'>
	 
		<table class='table table-responsive'>
	 
			<tr>
				<td class='width-30-percent'>نام درس</td>
				<td><input type='text' name='course_name' class='form-control' required value="<?php echo isset($_POST['course_name']) ? htmlspecialchars($_POST['course_name'], ENT_QUOTES) : "";  ?>" /></td>
			</tr>
	 
			<tr>
				<td>ترم تحصیلی</td>
				<td><input type='text' name='course_term' class='form-control' required value="<?php echo isset($_POST['course_term']) ? htmlspecialchars($_POST['course_term'], ENT_QUOTES) : "";  ?>" /></td>
			</tr>
	 
			<tr>
				<td>کد درس</td>
				<td><input type='text' name='course_code' class='form-control' required value="<?php echo isset($_POST['course_code']) ? htmlspecialchars($_POST['course_code'], ENT_QUOTES) : "";  ?>" /></td>
			</tr>         
	 
			<tr>
				<td></td>
				<td>
					<button type="submit" class="btn btn-primary">
						<span class="glyphicon glyphicon-plus"></span> ثبت درس
					</button>
                    <a href='read_courses.php' class='btn btn-success left-margin  btn-sm'>
						<span class='glyphicon glyphicon-play'></span> بازگشت 
					</a> 
				</td>
			</tr>
	 
		</table>
	</form>
	<?php
 
echo "</div>";
 
// include page footer HTML
include_once "layout_foot.php";
?>