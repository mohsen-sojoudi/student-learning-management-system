<?php
// core configuration
include_once "../config/core.php";

// check if logged in as admin
include_once "login_checker.php";

// get ID of the user to be read
$id = $_SESSION['user_id'];
 
// include database and object files
include_once '../config/database.php';
include_once '../objects/user.php';
 
// get database connection
$database = new Database();
$db = $database->getConnection();
 
// prepare objects
$user = new User($db);
 
// set ID property of user to be read
$user->id = $id;
 
// read the details of user to be read
$user->readOne();
 
// set page header
$page_title = "ویرایش اطلاعات دانشجو";
include_once "layout_head.php";
 
// if the form was submitted
if($_POST){
 
    // set user property values
    $user->firstname = $_POST['firstname'];
    $user->lastname = $_POST['lastname'];
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];
    $user->contact_number = $_POST['contact_number'];
    $user->access_level = 'Student';
 
    // update the user
    if($user->update()){
        echo "<div class='alert alert-success alert-dismissable'>";
            echo "اطلاعات دانشجو بروز شد.";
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
            <th>نام</th>
            <td><input type='text' name='firstname' value='<?php echo $user->firstname; ?>' class='form-control' /></td>
        </tr>
 
        <tr>
            <th>نام خانوادگی</th>
            <td><input type='text' name='lastname' value='<?php echo $user->lastname; ?>' class='form-control' /></td>
        </tr>
        
        <tr>
            <th>شماره دانشجویی</th>
            <td><input type='text' name='email' value='<?php echo $user->email; ?>' class='form-control' /></td>
        </tr>
        
        <tr>
            <th>رمز عبور</th>
            <td><input type='password' name='password' class='form-control'  required="required" /></td>
        </tr>
 
        <tr>
            <th>شماره تماس</th>
            <td><input type='number' name='contact_number' value='<?php echo $user->contact_number; ?>' class='form-control' /></td>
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