<?php
echo "<div class='right-button-margin'>";
    echo "<a href='read_grades.php' class='btn btn-primary pull-left'>
	<span class='glyphicon glyphicon-list'></span>
	لیست دانشجویان</a>";
echo "</div>";
// display the table if the number of users retrieved was greater than zero
if($num>0){
 
    echo "<table id='grades' class='table table-hover table-responsive table-bordered'>";    // table headers
     echo "<thead>";

    echo "<tr>";
        echo "<th class='info'>نام دانشجو</th>";
        echo "<th class='info'>درس</th>";
        echo "<th class='info'>فعالیت کلاسی</th>";
        echo "<th class='info'>حضور و غیاب</th>";
        echo "<th class='info'>تمرین و پروژه</th>";
        echo "<th class='info'>پایان ترم</th>";
        echo "<th class='warning text-center'>جمع کل</th>";
	echo "</tr></thead><tbody>";
	// loop through the course records
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
 
        // display course details
        echo "<tr>";
			$user->id = $user_id;
			$user->readName();
            echo "<td>{$user->firstname} {$user->lastname}</td>";
			$course->id = $course_id;
			$course->readName();
            echo "<td>{$course->course_name}</td>";
            echo "<td>{$activity}</td>";
            echo "<td>{$attendance}</td>";
            echo "<td>{$practice}</td>";
            echo "<td>{$finals}</td>";
            echo "<td class='warning text-center'>".($activity+$attendance+$practice+$finals)."</td>";
        echo "</tr>";        }
 
    echo "</tbody></table>";
 
}
 
// tell the user there are no selfies
else{
    echo "<div class='alert alert-danger'>
        <strong>نمره ای یافت نشد.</strong>
    </div>";
}
?>