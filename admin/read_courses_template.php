<?php
echo "<div class='right-button-margin'>";
    echo "<a href='register_course.php' class='btn btn-primary pull-left'>
	<span class='glyphicon glyphicon-plus'></span>
	ثبت درس</a>";
echo "</div>";
// display the table if the number of users retrieved was greater than zero
if($num>0){
 
    echo "<table id='courses' class='table table-hover table-responsive table-bordered'>";    // table headers

		echo "<thead>";
	    echo "<tr class='active'>";
        echo "<th>کد درس</th>";
        echo "<th>نام درس</th>";
        echo "<th>ترم</th>";
        echo "<th>تعداد دانشجو</th>";
        echo "<th>عملیات</th>";
		echo "</tr></thead><tbody>";
    
	// loop through the course records		
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
 
        // display course details
        echo "<tr>";
            echo "<td>{$course_code}</td>";
            echo "<td>{$course_name}</td>";
            echo "<td>{$course_term}</td>";
            echo "<td>{$total}</td>";

		// read, edit and delete buttons
		echo "<td><a href='read_course.php?id={$course_id}' class='btn btn-primary left-margin btn-sm'>
			<span class='glyphicon glyphicon-list'></span> مشاهده
		</a>
		 
		<a href='update_course.php?id={$course_id}' class='btn btn-info left-margin  btn-sm'>
			<span class='glyphicon glyphicon-edit'></span> ویرایش
		</a>
		 
		<a delete-course-id='{$course_id}' class='btn btn-danger btn-sm delete-course-object left-margin'>
			<span class='glyphicon glyphicon-remove'></span> حذف
		</a></td>";

        echo "</tr>";
        }
 
    echo "</tbody></table>";
 
}
 
// tell the user there are no selfies
else{
    echo "<div class='alert alert-danger'>
        <strong>درسی یافت نشد.</strong>
    </div>";
}
?>