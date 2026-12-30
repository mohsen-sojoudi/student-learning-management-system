<?php
// core configuration
include_once "../config/core.php";
 
// set page title
$page_title = "ثبت تمرین";
 
// include login checker
include_once "login_checker.php";

// get ID of the user to be read
$user_id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
 
// include classes
include_once '../config/database.php';
include_once '../objects/exercise.php';
include_once '../objects/course.php';

// get database connection
$database = new Database();
$db = $database->getConnection();

// prepare objects
$course = new Course($db);
$course->user_id  = $_SESSION['user_id'];

// include page header HTML
include_once "layout_head.php";
 
		// if form was posted
		if($_POST){
			
			// initialize objects
			$exercise = new Exercise($db);
			
			// create exercise name
			if(empty($_POST['exercise_others'])) {
				$exercise_name = $_POST['exercise_course_name'].' - '.$_POST['exercise_chapter'];
				$exercise_type = 0 ;
			} else {
				$exercise_name = $_POST['exercise_others'];
				$exercise_type = 1 ;
			}	

			// set course email to detect if it already exists
			$exercise->course_id = $_POST['exercise_course'];
			$exercise->exercise_name = $exercise_name;
			$exercise->user_id = $user_id;

			// check if email already exists
			if($exercise->exerciseExists()){
				echo "<div class='alert alert-danger'>";
					echo "اطلاعات فصل موجود است. لذا تنها فایل بروز شد.";
				echo "</div>";
				if(!empty($_FILES["exercise_path"]["name"]))
					{
						$chapter = explode(" ", $_POST['exercise_chapter']);$temp = explode(".", $_FILES["exercise_path"]["name"]);
						$newfilename = $user_id.'-'.end($chapter).'.'. end($temp);
						$exercise_path = $newfilename;
						//echo $exercise_path;

					}else{
						$exercise_path = "";
					}
				$exercise->exercise_path = $exercise_path;
				$exercise->uploadExercise();
			}
			
			else{
			
				// set values to object properties
				if(!empty($_FILES["exercise_path"]["name"]))
					{
						$chapter = explode(" ", $_POST['exercise_chapter']);$temp = explode(".", $_FILES["exercise_path"]["name"]);
						$newfilename = $user_id.'-'.end($chapter).'.'. end($temp);
						$exercise_path = $newfilename;

					}else{
						$exercise_path = "";
				}
				$exercise->exercise_path = $exercise_path;
				$exercise->exercise_type = $exercise_type;
				$exercise->user_id = $user_id;

				if($exercise->create()){
			 
				echo "<div class='alert alert-info'>";
					echo "تمرین با موفقیت در سیستم ثبت گردید.<b><a href='{$home_url}users/read_exercise.php?id={$_SESSION['user_id']}' class='btn btn-success left-margin  btn-sm'>لیست تمرین ها</a></b>";
				echo "</div>";
			 
				echo $exercise->uploadExercise();
				
				// empty posted values
				$_POST=array();
			 
				}else{
					echo "<div class='alert alert-danger' role='alert'>خطا در ثبت! مجدداً تلاش نمایید.</div>";
				}
	}
}
	?>
	<form action='register_exercise.php?id=<?php echo $user_id ?>' method='post' id='register' enctype="multipart/form-data">
	 
		<table class='table table-responsive'>
	 
			<tr>
				<td class='width-30-percent'>عنوان تمرین</td>
				<td>               
				<div class='row'>
					<div class='col-sm-6'>
						<div class='form-group'>
				<select class='form-control' name='exercise_chapter' onchange='CheckChapter(this.value);'>
						<option value="فصل 1">فصل 1</option>
						<option value="فصل 2">فصل 2</option>
						<option value="فصل 3">فصل 3</option>
						<option value="فصل 4">فصل 4</option>
						<option value="فصل 5">فصل 5</option>
						<option value="فصل 6">فصل 6</option>
						<option value="فصل 7">فصل 7</option>
						<option value="فصل 8">فصل 8</option>
						<option value="فصل 9">فصل 9</option>
						<option value="فصل 10">فصل 10</option>
						<option value="others">سایر</option>
					</select>
						</div>
					</div>
					<div class='col-sm-6'>
						<div class='form-group'>
				<?php
				$stmt = $course->readUserCourse();
				 
				// put them in a select drop-down
				echo "<select class='form-control' name='exercise_course' onchange='CheckCourse(this);' >";				
					while ($row_course = $stmt->fetch(PDO::FETCH_ASSOC)){
							$course_id=$row_course['course_id'];
							$course_name = $row_course['course_name'];
				 
						echo "<option value='$course_id'>";				 
						echo "$course_name</option>";
					}
				echo "</select>";
				echo "<input id='courseName' type='hidden' name ='exercise_course_name' value='' />";
				?>
						</div>
					</div>
					<div class='col-sm-12'>
						<div class='form-group'>
					<input type="text" name="exercise_others" id="others"  class='form-control' style='display:none' />
						</div>
					</div>
				</div>
				</td>
			</tr>
	 
			<tr>
				<td>فایل تمرین</td>
				<td><input type="file" name="exercise_path" /></td>
			</tr>        
	 
			<tr>
				<td></td>
				<td>
					<button type="submit" class="btn btn-primary btn-sm">
						<span class="glyphicon glyphicon-plus"></span> ثبت تمرین
					</button>
                    <a href='read_exercise.php?id=<?php echo $_SESSION['user_id'] ?>' class='btn btn-success left-margin  btn-sm'>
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