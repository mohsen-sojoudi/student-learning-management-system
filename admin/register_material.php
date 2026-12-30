<?php
// core configuration
include_once "../config/core.php";
 
// set page title
$page_title = "ثبت جزوه";
 
// include login checker
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/material.php';
include_once '../objects/course.php';

// get database connection
$database = new Database();
$db = $database->getConnection();

// prepare objects
$course = new Course($db);
 
// include page header HTML
include_once "layout_head.php";
 
		// if form was posted
		if($_POST){
		 
			// initialize objects
			$material = new Material($db);
		 	
			// create mat name
			if(empty($_POST['mat_others'])) {
				$mat_name = $_POST['mat_course_name'].' - '.$_POST['mat_chapter'];
				$mat_type = 0 ;
			} else {
				$mat_name = $_POST['mat_others'];
				$mat_type = 1 ;
			}	

			// set course email to detect if it already exists
			$material->course_id = $_POST['mat_course'];
			$material->mat_name = $mat_name;

			// check if email already exists
			if($material->MaterialExists()){
				echo "<div class='alert alert-danger'>";
					echo "اطلاعات فصل موجود است. لذا تنها فایل بروز شد.";
				echo "</div>";
				$mat_path=!empty($_FILES["mat_path"]["name"]) ? basename($_FILES["mat_path"]["name"]) : "";
				$material->mat_path = $mat_path;
				$material->uploadMaterial();
			}
			
			else{
			
				// set values to object properties
				$mat_path=!empty($_FILES["mat_path"]["name"]) ? basename($_FILES["mat_path"]["name"]) : "";
				$material->mat_path = $mat_path;
				$material->mat_type = $mat_type;

				if($material->create()){
			 
				echo "<div class='alert alert-info'>";
					echo "جزوه با موفقیت در سیستم ثبت گردید.<b><a href='{$home_url}admin/read_materials.php' class='btn btn-success left-margin  btn-sm'>لیست جزوه ها</a></b>";
				echo "</div>";
			 
				echo $material->uploadMaterial();
				
				// empty posted values
				$_POST=array();
			 
				}else{
					echo "<div class='alert alert-danger' role='alert'>خطا در ثبت! مجدداً تلاش نمایید.</div>";
				}
	}
}
	?>
	<form action='register_material.php' method='post' id='register' enctype="multipart/form-data">
	 
		<table class='table table-responsive'>
	 
			<tr>
				<td class='width-30-percent'>عنوان مطلب</td>
				<td>               
				<div class='row'>
					<div class='col-sm-6'>
						<div class='form-group'>
				<select class='form-control' name='mat_chapter' onchange='CheckChapter(this.value);'>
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
				$stmt = $course->read();
				 
				// put them in a select drop-down
				echo "<select class='form-control' name='mat_course' onchange='CheckCourse(this);' >";
						echo "<option>انتخاب نمایید</option>";					
					while ($row_course = $stmt->fetch(PDO::FETCH_ASSOC)){
							$course_id=$row_course['course_id'];
							$course_name = $row_course['course_name'];
				 
						echo "<option value='$course_id'>";				 
						echo "$course_name</option>";
					}
				echo "</select>";
				echo "<input id='courseName' type='hidden' name ='mat_course_name' value='' />";
				?>
						</div>
					</div>
					<div class='col-sm-12'>
						<div class='form-group'>
					<input type="text" name="mat_others" id="others"  class='form-control' style='display:none' />
						</div>
					</div>
				</div>
				</td>
			</tr>
	 
			<tr>
				<td>فایل مطلب</td>
				<td><input type="file" name="mat_path" /></td>
			</tr>        
	 
			<tr>
				<td></td>
				<td>
					<button type="submit" class="btn btn-primary">
						<span class="glyphicon glyphicon-plus"></span> ثبت جزوه
					</button>
                    <a href='read_materials.php' class='btn btn-success left-margin  btn-sm'>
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