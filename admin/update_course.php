<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the course to be read
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
 
// include database and object files
include_once '../config/database.php';
include_once '../objects/course.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$course = new Course($db);
 
// set ID property of course to be read
$course->course_id = $id;
 
// read the details of course to be read
$course->readOne();
 
// set page header
$page_title = "ویرایش اطلاعات درس";
include_once "layout_head.php";

echo "<div class='right-button-margin'>";
    echo "<a href='read_courses.php' class='btn btn-primary pull-left'>
	<span class='glyphicon glyphicon-list'></span>
	لیست دورس</a>";
echo "</div>";
 
// if the form was submitted
if($_POST){
 
    // set user property values
    $course->course_name = $_POST['course_name'];
    $course->course_term = $_POST['course_term'];
    $course->course_code = $_POST['course_code'];


    // update the course
    if($course->update()){
        echo "<div class='alert alert-success alert-dismissable'>";
            echo "اطلاعات درس بروز شد.";
        echo "</div>";
    }
 
    // if unable to update the user, tell the user
    else{
        echo "<div class='alert alert-danger alert-dismissable'>";
            echo "عدم توانایی در بروزرسانی اطلاعات!";
        echo "</div>";
    }
}
?>
 
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id={$id}");?>" method="post">
    <table id='example' class='table table-hover table-responsive table-bordered'>
 
        <tr>
            <th>نام درس</th>
            <td><input type='text' name='course_name' value='<?php echo $course->course_name; ?>' class='form-control' /></td>
        </tr>
 
        <tr>
            <th>ترم تحصیلی</th>
            <td><input type='text' name='course_term' value='<?php echo $course->course_term; ?>' class='form-control' /></td>
        </tr>
        
        <tr>
            <th>کد درس</th>
            <td><input type='text' name='course_code' value='<?php echo $course->course_code; ?>' class='form-control' /></td>
        </tr>
 
        <tr>
            <td></td>
            <td>
                <button type="submit" class="btn btn-primary">ویرایش</button>
            </td>
        </tr>
 
    </table>
</form>
<?php
// set page footer
include_once "layout_foot.php";
?>