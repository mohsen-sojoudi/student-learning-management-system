<?php
echo "<div class='right-button-margin'>";
    echo "<a href='register.php' class='btn btn-primary pull-left'>
	<span class='	glyphicon glyphicon-plus'></span>
	ثبت دانشجو</a>";
echo "</div>";

// display the table if the number of users retrieved was greater than zero
if($num>0){
 
    echo "<table id='users' class='table table-hover table-responsive table-bordered'>";    // table headers
     echo "<thead>";

    echo "<tr class='active'>";
        echo "<th>#</th>";
        echo "<th>نام</th>";
        echo "<th>نام خانوادگی</th>";
        echo "<th>شماره دانشجویی</th>";
        echo "<th>شماره تماس</th>";
		echo "<th>فعالیت ها</th>";
	echo "</tr></thead><tbody>";
    // loop through the user records		

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
 
        // display user details
        echo "<tr>";
            echo "<td>{$id}</td>";
            echo "<td>{$firstname}</td>";
            echo "<td>{$lastname}</td>";
            echo "<td>{$email}</td>";
            echo "<td>{$contact_number}</td>";

		// read, edit and delete buttons
		echo "<td><a href='read_user.php?id={$id}' class='btn btn-primary left-margin btn-sm'>
			<span class='glyphicon glyphicon-list'></span> مشاهده
		</a>

		<a href='register_take.php?id={$id}' class='btn btn-success left-margin  btn-sm'>
			<span class='glyphicon glyphicon-envelope'></span> پذیرش دانشجو 
		</a> 
		 
		<a href='update_user.php?id={$id}' class='btn btn-info left-margin  btn-sm'>
			<span class='glyphicon glyphicon-edit'></span> ویرایش
		</a>
		 
		<a delete-id='{$id}' class='btn btn-danger btn-sm delete-object left-margin'>
			<span class='glyphicon glyphicon-remove'></span> حذف
		</a></td>";

        echo "</tr>";
		        }
 
    echo "</tbody></table>";
}
 
// tell the user there are no selfies
else{
    echo "<div class='alert alert-danger'>
        <strong>دانشجویی یافت نشد.</strong>
    </div>";
}
?>