<?php
// core configuration
include_once "../config/core.php";
 
// check if logged in as admin
include_once "login_checker.php";

// get ID of the quiz to be read
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: missing ID.');
 
// include database and object files
include_once '../config/database.php';
include_once '../objects/quiz.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$quiz = new quiz($db);
 
// set ID property of quiz to be read
$quiz->quiz_id = $id;
 
// read the details of quiz to be read
$quiz->readOnes();
 
// set page header
$page_title = "ویرایش سوالات";
include_once "layout_head.php";

echo "<div class='right-button-margin'>";
    echo "<a href='read_quizes.php' class='btn btn-primary pull-left'>
	<span class='glyphicon glyphicon-list'></span>
	لیست آزمون ها</a>";
echo "</div>";
 
// if the form was submitted
if($_POST){
 
    // set user property values
    $quiz->question = $_POST['question'];
    $quiz->ans1 = $_POST['ans1'];
    $quiz->ans2 = $_POST['ans2'];
    $quiz->ans3 = $_POST['ans3'];
    $quiz->ans4 = $_POST['ans4'];
    $quiz->ans0 = $_POST['ans0'];


    // update the quiz
    if($quiz->update()){
        echo "<div class='alert alert-success alert-dismissable'>";
            echo "اطلاعات سوال بروز شد.";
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
            <th>سوال</th>
            <td><input type='text' name='question' value='<?php echo $quiz->question; ?>' class='form-control' /></td>
        </tr>
 
        <tr>
            <th>گزینه اول</th>
            <td><input type='text' name='ans1' value='<?php echo $quiz->ans1; ?>' class='form-control' /></td>
        </tr>
        
        <tr>
            <th>گزینه دوم</th>
            <td><input type='text' name='ans2' value='<?php echo $quiz->ans2; ?>' class='form-control' /></td>
        </tr>
 
        <tr>
            <th>گزینه سوم</th>
            <td><input type='text' name='ans3' value='<?php echo $quiz->ans3; ?>' class='form-control' /></td>
        </tr>
        
        <tr>
            <th>گزینه چهارم</th>
            <td><input type='text' name='ans4' value='<?php echo $quiz->ans4; ?>' class='form-control' /></td>
        </tr>
        
        <tr>
            <th>پاسخ</th>
				<td><select class='form-control' name='ans0'>
                		<option value="1" <?php echo ($quiz->ans0 == 1)?'selected':''; ?>>گزینه اول</option>
                		<option value="2" <?php echo ($quiz->ans0 == 2)?'selected':''; ?>>گزینه دوم</option>
                		<option value="3" <?php echo ($quiz->ans0 == 3)?'selected':''; ?>>گزینه سوم</option>
                		<option value="4" <?php echo ($quiz->ans0 == 4)?'selected':''; ?>>گزینه چهارم</option>
                    </select>
                </td>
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