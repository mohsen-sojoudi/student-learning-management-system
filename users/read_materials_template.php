<?php
// display the table if the number of users retrieved was greater than zero
if($num>0){
 
    echo "<table id ='stdMaterial' class='table table-hover table-responsive table-bordered'>";    // table headers
     echo "<thead>";

    echo "<tr class='active'>";
        echo "<th>نام درس</th>";
        echo "<th>عنوان</th>";
        echo "<th>دانلود</th>";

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
			echo "<td><a href='../students/uploads/lectures/{$mat_path}' class='btn btn-success left-margin btn-sm'>
				<span class='glyphicon glyphicon-download'></span> دانلود
			</a>";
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