<?php

if($num>0){
	
 	echo "<div class='page-header'>";
	echo "<h1>اطلاعات دروس</h1>";
	echo "</div>";
    echo "<table id='example' class='table table-hover table-responsive table-bordered'>";    // table headers
     echo "<thead>";

    echo "<tr class='active'>";
        echo "<th>نام درس</th>";
        echo "<th>نمره درس</th>";
        echo "<th>مطالب درس</th>";
        echo "<th>تمرین درس</th>";
	echo "</tr></thead><tbody>";
	
    // loop through the user records		
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
 
        // display user details
        echo "<tr>";
			
			$course->id = $course_id;
			$course->readName();
			echo "<td>{$course->course_name}</td><td>";
			
			if( $row['total'] == 0 )
				
				echo "<a href='register_grade.php?id={$course_id}&user_id={$id}' class='btn btn-success left-margin  btn-sm'>
				<span class='glyphicon glyphicon-plus' title='ثبت نمره'></span> 
				</a>";
			else
			
			echo "<a href='read_grade.php?id={$course_id}&user_id={$id}' class='btn btn-primary left-margin btn-sm'>
				<span class='glyphicon glyphicon-list' title='مشاهده نمره'></span> 
				</a>
				
				<a href='register_grade.php?id={$course_id}&user_id={$id}' class='btn btn-info left-margin  btn-sm'>
				<span class='glyphicon glyphicon-edit' title='ویرایش نمره'></span> 
				</a>";
			
			echo "</td><td>
			<a href='read_material.php?id={$course_id}' class='btn btn-primary left-margin btn-sm'>
				<span class='glyphicon glyphicon-eye-open' title='مشاهده جزوه'></span> 
			</a>
			</td>";
			
			echo "<td><a href='read_exercise.php?id={$course_id}&user_id={$id}' class='btn btn-primary left-margin btn-sm'>
				<span class='glyphicon glyphicon-eye-open' title='مشاهده تمرین ها'></span> 
			</a></td>";
			
        echo "</tr>";        
		
		}
 
    echo "</tbody></table>";
}
 
// tell the user there are no selfies
else{
    echo "<div class='alert alert-danger'>
        <strong>واحد درسی توسط دانشجو انتخاب نشده است.<a href='register_take.php?id={$id}' class='btn btn-success left-margin  btn-sm'> پذیرش دانشجو</a></strong>
    </div>";
}
?>