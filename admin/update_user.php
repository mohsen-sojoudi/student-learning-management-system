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

echo "<div class='right-button-margin'>";
    echo "<a href='read_users.php' class='btn btn-primary pull-left'>
	<span class='	glyphicon glyphicon-list'></span>
	لیست دانشجویان</a>";
echo "</div>";
 
// if the form was submitted
if($_POST){
 
    // set user property values
    $user->firstname = $_POST['firstname'];
    $user->lastname = $_POST['lastname'];
    $user->email = $_POST['email'];
    $user->password = $_POST['password'];
    $user->contact_number = $_POST['contact_number'];
    $user->access_level = $_POST['access_level'];
 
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
            <td><input type='password' name='password' value='<?php echo $user->password; ?>' class='form-control' /></td>
        </tr>
 
        <tr>
            <th>شماره تماس</th>
            <td><input type='number' name='contact_number' value='<?php echo $user->contact_number; ?>' class='form-control' /></td>
        </tr>
      
        <tr>
            <th>سطح دسترسی</th>
            <td>
                <!-- categories select drop-down will be here -->
				<?php
				$stmt = $user->read();
				 
				// put them in a select drop-down
				echo "<select class='form-control' name='access_level'>";
				 
					echo "<option>انتخاب نمایید...</option>";
					while ($row_user = $stmt->fetch(PDO::FETCH_ASSOC)){
							$user_access_level = $row_user['access_level'];
				 
						// current category of the user must be selected
						if($user->access_level==$user_access_level){
							echo "<option value='$user_access_level' selected>";
						}else{
							echo "<option value='$user_access_level'>";
						}
				 
						echo "$user_access_level</option>";
					}
				echo "</select>";
				?>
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