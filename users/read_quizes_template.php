<?php
// display the table if the number of users retrieved was greater than zero
if($num>0){
 
    echo "<table id='quizes' class='table table-hover table-responsive table-bordered'>";    // table headers

		echo "<thead>";
	    echo "<tr class='active'>";
        echo "<th>نام درس</th>";
        echo "<th>شماره آزمون</th>";
        echo "<th>عملیات</th>";
		echo "</tr></thead><tbody>";
    
	// loop through the quiz records		
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        extract($row);
 
        // display quiz details
        echo "<tr>";
            echo "<td>{$course_name}</td><td>";
			if($test_id == 1)
				echo "میان ترم مهرماه";
			elseif($test_id == 2)
				echo "میان ترم بهمن ماه";
			elseif($test_id == 3)
				echo "پایان ترم مهر ماه";
			else
				echo "پایان ترم بهمن ماه";
		// read, edit and delete buttons
		if($quiz->checkQuiz($course_id))
			echo "</td><td><a href='read_grades.php' class='btn btn-warning left-margin btn-sm'>
			<span class='glyphicon glyphicon-list'></span> نمایش نمره </a></td>";
		else
		echo "</td><td><a href='read_quiz.php?id={$test_id}&courseid={$course_id}' class='btn btn-success left-margin btn-sm'>
			<span class='glyphicon glyphicon-list'></span> شروع آزمون </a></td>";
        echo "</tr>";
        }
 
    echo "</tbody></table>";
 
}
 
// tell the user there are no selfies
else{
    echo "<div class='alert alert-danger'>
        <strong>آزمونی یافت نشد.</strong>
    </div>";
}
?>