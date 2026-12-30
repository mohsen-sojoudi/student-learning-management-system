<?php
// core configuration
include_once "../config/core.php";
 
// set page title
$page_title = "ثبت آزمون";
 
// include login checker
include_once "login_checker.php";
 
// include classes
include_once '../config/database.php';
include_once '../objects/quiz.php';
include_once '../objects/course.php';
 
// include page header HTML
include_once "layout_head.php";

		// get database connection
		$database = new Database();
		$db = $database->getConnection();

		$course = new course($db);
 
		// if form was posted
		if($_POST){
		 
			// initialize objects
			$quiz = new Quiz($db);
		 
			// set quiz email to detect if it already exists
			$quiz->question=$_POST['question'];
		 
			// check if email already exists
			if($quiz->quizExists()){
				echo "<div class='alert alert-danger'>";
					echo "سوال مورد نظر در سیستم موجود است. لطفاً مجددا تلاش نمایید!";
				echo "</div>";
			}
		 
			else{
			
			// set values to object properties
			$quiz->question=$_POST['question'];
			$quiz->ans1=$_POST['ans1'];
			$quiz->ans2=$_POST['ans2'];
			$quiz->ans3=$_POST['ans3'];
			$quiz->ans4=$_POST['ans4'];
			$quiz->ans0=$_POST['ans0'];
			$quiz->test_id=$_POST['test_id'];
			$quiz->course_id=$_POST['course_id'];
			 
			// create the quiz
			if($quiz->create()){
			 
				echo "<div class='alert alert-info'>";
					echo "سوال با موفقیت در سیستم ثبت گردید.<b><a href='{$home_url}admin/read_quizes.php' class='btn btn-success left-margin  btn-sm'>لیست آزمون ها</a></b>";
				echo "</div>";
			 
				// empty posted values
				$_POST=array();
			 
			}else{
				echo "<div class='alert alert-danger' role='alert'>خطا در ثبت! مجدداً تلاش نمایید.</div>";
			}
		}
	}
	?>
	<form action='register_quiz.php' method='post' id='register'>
	 
		<table class='table table-responsive'>
	 
			<tr>
				<td>سوال</td>
				<td colspan="3"><input type='text' name='question' class='form-control' required value="<?php echo isset($_POST['question']) ? htmlspecialchars($_POST['question'], ENT_QUOTES) : "";  ?>" /></td>
			</tr>
	 
			<tr>
				<td>گزینه اول</td>
				<td><input type='text' name='ans1' class='form-control' required value="<?php echo isset($_POST['ans1']) ? htmlspecialchars($_POST['ans1'], ENT_QUOTES) : "";  ?>" /></td>
                
				<td>گزینه دوم</td>
				<td><input type='text' name='ans2' class='form-control' required value="<?php echo isset($_POST['ans2']) ? htmlspecialchars($_POST['ans2'], ENT_QUOTES) : "";  ?>" /></td>
			</tr>	 

			<tr>
				<td>گزینه سوم</td>
				<td><input type='text' name='ans3' class='form-control' required value="<?php echo isset($_POST['ans3']) ? htmlspecialchars($_POST['ans3'], ENT_QUOTES) : "";  ?>" /></td>

				<td>گزینه چهارم</td>
				<td><input type='text' name='ans4' class='form-control' required value="<?php echo isset($_POST['ans4']) ? htmlspecialchars($_POST['ans4'], ENT_QUOTES) : "";  ?>" /></td>
			</tr>    
                 
			<tr>
				<td>پاسخ صحیح</td>
				<td><select class='form-control' name='ans0'>
                		<option value="1">گزینه اول</option>
                		<option value="2">گزینه دوم</option>
                		<option value="3">گزینه سوم</option>
                		<option value="4">گزینه چهارم</option>
                    </select>
                </td>
				<td>آزمون</td>
				<td><select class='form-control' name='test_id'>
                		<option value="1">میان ترم مهرماه</option>
                		<option value="2">میان ترم بهمن ماه</option>
                		<option value="3">پایان ترم مهرماه</option>
                		<option value="4">پایان ترم بهمن ماه</option>
                    </select>
                </td>
                </tr>
                <tr>
            				<td>انتخاب درس</td>
                            <td colspan="3">
			<?php
				$stmt = $course->read();
				 
				// put them in a select drop-down
				echo "<select class='form-control' name='course_id'>";
						echo "<option>انتخاب درس</option>";					
					while ($row_course = $stmt->fetch(PDO::FETCH_ASSOC)){
							$course_id=$row_course['course_id'];
							$course_name = $row_course['course_name'];
				 
						echo "<option value='$course_id'>";				 
						echo "$course_name</option>";
					}
				echo "</select>";
				?>
                </td>
            </tr>    
			<tr>
				<td></td>
				<td>
					<button type="submit" class="btn btn-primary">
						<span class="glyphicon glyphicon-plus"></span> ثبت سوال
					</button>
                    <a href='read_quizes.php' class='btn btn-success left-margin  btn-sm'>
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