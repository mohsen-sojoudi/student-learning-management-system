<?php
echo "<div class='right-button-margin'>";
    echo "<a href='register_exercise.php?id={$_SESSION['user_id']}' class='btn btn-primary pull-left'>
	<span class='glyphicon glyphicon-plus'></span>
	ثبت تمرین</a>";
echo "</div>";
// display the table if the number of users retrieved was greater than zero
if($num>0){
 
    echo "<table id='example' class='table table-hover table-responsive table-bordered'>";    // table headers
     echo "<thead>";

    echo "<tr class='active'>";
        echo "<th>نام درس</th>";
        echo "<th>عنوان</th>";
        echo "<th>دانلود</th>";
        echo "<th>عملیات</th>";
	echo "</tr></thead><tbody>";
    
	// loop through the course records		
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
 
        // display course details
        echo "<tr>";
			$course->id = $course_id;
			$course->readName();
			echo "<td>{$course->course_name}</td>";
            echo "<td>{$exercise_name}</td>";
			echo "<td><a href='../uploads/lectures/{$exercise_path}' class='btn btn-success left-margin btn-sm'>
				<span class='glyphicon glyphicon-download'></span> دانلود
			</a>";
			// read, edit and delete buttons
			 echo"<td>
			<a delete-exe-id='{$exercise_id}' class='btn btn-danger btn-sm delete-exe-object left-margin'>
				<span class='glyphicon glyphicon-remove'></span> حذف
			</a></td>";
	
			echo "</tr>";        
			}
 
    echo "</tbody></table>";
 
}
 
// tell the user there are no selfies
else{
    echo "<div class='alert alert-danger'>
        <strong>تمرینی یافت نشد.</strong>
    </div>";
}
?>