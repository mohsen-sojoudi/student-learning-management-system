<?php
echo "<div class='right-button-margin'>";
    echo "<a href='register_material.php' class='btn btn-primary pull-left'>
	<span class='glyphicon glyphicon-plus'></span>
	ثبت جزوه</a>";
echo "</div>";
// display the table if the number of users retrieved was greater than zero
if($num>0){
 
    echo "<table id='materials' class='table table-hover table-responsive table-bordered'>";    // table headers
     echo "<thead>";

    echo "<tr class='active'>";
        echo "<th>نام درس</th>";
        echo "<th>عنوان</th>";
        echo "<th>نوع</th>";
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
            echo "<td>{$mat_name}</td>";
			echo ($row['mat_type'] == 0 ? "<td>اسلاید</td>" : "<td>اعلان</td>" );
			echo "<td><a href='../uploads/lectures/{$mat_path}' class='btn btn-success left-margin btn-sm'>
				<span class='glyphicon glyphicon-download'></span> دانلود
			</a>";
			// read, edit and delete buttons
			 echo"<td>
			<a delete-mat-id='{$mat_id}' class='btn btn-danger btn-sm delete-mat-object left-margin'>
				<span class='glyphicon glyphicon-remove'></span> حذف
			</a></td>";
	
			echo "</tr>";   
	     }
 
    echo "</tbody></table>";
}
 
// tell the user there are no selfies
else{
    echo "<div class='alert alert-danger'>
        <strong>جزوه درسی یافت نشد.</strong>
    </div>";
}
?>