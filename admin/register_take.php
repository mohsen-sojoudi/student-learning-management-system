<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the user to be read
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
 
// include database and object files
include_once '../config/database.php';
include_once '../objects/user.php';
include_once '../objects/course.php';
include_once '../objects/take.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$user = new User($db);
$course = new Course($db);
$take = new Take($db);
 
// set ID property of user to be read
$user->id = $id;
 
// read the details of user to be read
$user->readOne();
 
// set page header
$page_title = "پذیرش دانشجو";
include_once "layout_head.php";

echo "<div class='right-button-margin'>";
    echo "<a href='read_users.php' class='btn btn-primary pull-left'>
	<span class='glyphicon glyphicon-list'></span>
	لیست دانشجویان</a>";
echo "</div>";
 
		// if form was posted
		if($_POST){
		 
			// set user email to detect if it already exists
			$take->user_id=$user->id;
			$take->course_id=$_POST['course_id'];
		 
			// check if email already exists
			if($take->takeExists()){
				echo "<div class='alert alert-danger'>";
					echo "دانشجو این واحد درسی را قبلاً انتخاب نموده است.";
				echo "</div>";
			}
		 
			else{
			
			// set values to object properties
			$take->user_id=$user->id;
			$take->course_id=$_POST['course_id'];
			 
			// create the user
			if($take->create()){
			 
				echo "<div class='alert alert-info'>";
					echo "واحد درسی برای دانشجو انتخاب گردید. <b><a href='{$home_url}admin/read_users.php' class='btn btn-primary left-margin btn-sm'>لیست دانشجویان</a></b>";
				echo "</div>";
			 
				// empty posted values
				$_POST=array();
			 
			}else{
				echo "<div class='alert alert-danger' role='alert'>خطا در ثبت! مجدداً تلاش نمایید.</div>";
			}
		}
	}
?>
 
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id={$id}");?>" method="post">
    <table id='example' class='table table-hover table-responsive table-bordered'>
 
        <tr>
            <th>نام</th>
            <th>نام خانوادگی</th>
            <th>شماره دانشجویی</th>
            <th>شماره تماس</th>
        </tr>
        
        <tr>
            <th><input type='text' name='firstname' value='<?php echo $user->firstname; ?>' class='form-control'   readonly="readonly" /></th>
            <th><input type='text' name='lastname' value='<?php echo $user->lastname; ?>' class='form-control'   readonly="readonly" /></th>
            <th><input type='text' name='email' value='<?php echo $user->email; ?>' class='form-control'   readonly="readonly" /></th>
            <th><input type='text' name='contact_number' value='<?php echo $user->contact_number; ?>' class='form-control'   readonly="readonly" /></th>
        </tr>
      
        <tr>
            <th>انتخاب درس</th>
            <th>
                <!-- course select drop-down will be here -->
				<?php
				$stmt = $course->read();
				 
				// put them in a select drop-down
				echo "<select class='form-control' name='course_id'>";
				
					while ($row_course = $stmt->fetch(PDO::FETCH_ASSOC)){
							$course_id=$row_course['course_id'];
							$course_name = $row_course['course_name'];
				 
						echo "<option value='$course_id'>";				 
						echo "$course_name</option>";
					}
				echo "</select>";
				?>
            </th>
            <th colspan="2"><button type="submit" class="btn btn btn-block btn-success">انتخاب درس</button></th>
        </tr>
    </table>
</form>
<?php
// set page footer
include_once "layout_foot.php";
?>