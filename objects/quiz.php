<?php
// 'quiz' object
class Quiz{
 
    // database connection and table name
    private $conn;
    private $table_name = "std_quiz";
 
    // object properties
    public $quiz_id;
    public $question;
    public $ans1;
    public $ans2;
    public $ans3;
    public $ans4;
    public $ans0;
    public $test_id;
    public $course_id;
	public $user_id;
	public $mark;
 
    // constructor
    public function __construct($db){
        $this->conn = $db;
    }
	
	// check if given email exist in the database
	function quizExists(){
	 
		// query to check if email exists
		$query = "SELECT question
				FROM " . $this->table_name . "
				WHERE question = ? 
				LIMIT 0,1";
	 
		// prepare the query
		$stmt = $this->conn->prepare( $query );
	 
		// sanitize
		$this->question=htmlspecialchars(strip_tags($this->question));
	 
		// bind given email value
		$stmt->bindParam(1, $this->question);
	
		// execute the query
		$stmt->execute();
	 
		// get number of rows
		$num = $stmt->rowCount();
	 
		// if email exists, assign values to object properties for easy access and use for php sessions
		if($num>0){
	 
			// get record details / values
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
	 
			// assign values to object properties
			$this->question = $row['question'];
	 
			// return true because quiz exists in the database
			return true;
		}
	 
		// return false if email does not exist in the database
		return false;
	}
	
	// create new user record
	function create(){
		// insert query
		$query = "INSERT INTO
					" . $this->table_name . "
				SET
					question = :question,
					ans1 = :ans1,
					ans2 = :ans2,
					ans3 = :ans3,
					ans4 = :ans4,
					ans0 = :ans0,
					course_id = :course_id,
					test_id = :test_id";
	 
		// prepare the query
		$stmt = $this->conn->prepare($query);
	 
		// sanitize
		$this->question=htmlspecialchars(strip_tags($this->question));
		$this->ans1=htmlspecialchars(strip_tags($this->ans1));
		$this->ans2=htmlspecialchars(strip_tags($this->ans2));
		$this->ans3=htmlspecialchars(strip_tags($this->ans3));
		$this->ans4=htmlspecialchars(strip_tags($this->ans4));
		$this->ans0=htmlspecialchars(strip_tags($this->ans0));
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
		$this->test_id=htmlspecialchars(strip_tags($this->test_id));
	 
		// bind the values
		$stmt->bindParam(':question', $this->question);
		$stmt->bindParam(':ans1', $this->ans1);
		$stmt->bindParam(':ans2', $this->ans2);
		$stmt->bindParam(':ans3', $this->ans3);
		$stmt->bindParam(':ans4', $this->ans4);
		$stmt->bindParam(':ans0', $this->ans0);
		$stmt->bindParam(':course_id', $this->course_id);
		$stmt->bindParam(':test_id', $this->test_id);

	 
		// execute the query, also check if query was successful
		if($stmt->execute()){
			return true;
		}else{
			$this->showError($stmt);
			return false;
		}
	 
	}
	
	public function showError($stmt){
		echo "<pre>";
			print_r($stmt->errorInfo());
		echo "</pre>";
	}
	
	
	// used to read quiz name by its ID
	function readName(){
	    
		$query = "SELECT quiz_name FROM " . $this->table_name . " WHERE quiz_id = ? limit 0,1";
	 
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->id);
		$stmt->execute();
	 
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		 
		$this->quiz_name = $row['quiz_name'];
	}
	
	// read all user records
	function readAll(){
	 
		// query to read all quiz records, with limit clause for pagination
		$query = " SELECT c.quiz_id, c.question, t.course_name, c.test_id,  c.course_id
					FROM " . $this->table_name . " as c
					JOIN std_course as t 
					WHERE t.course_id = c.course_id
					Group by c.course_id, c.test_id";
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
	 
		// execute query
		$stmt->execute();
	 
		// return values
		return $stmt;
	}
	
	// active quiz
	function actQuiz($status){
	 	
		// query to read all quiz records, with limit clause for pagination
		$query = " UPDATE " . $this->table_name . " set status = ".$status." 
				   WHERE course_id = ? ";
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->course_id);
		$stmt->execute();
		return $stmt;
	}
	
	//read all quiz
	function readOne(){
		
		$query = "SELECT	quiz_id, question, ans1, ans2, ans3, ans4, ans0
				 FROM " . $this->table_name . "
				 WHERE	course_id = ? AND test_id = ?";
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->course_id);
		$stmt->bindParam(2, $this->test_id);
		$stmt->execute();
		return $stmt;
	
	}
	
	//read all quiz
	function readwithUser($course_id,$test_id){
		
		$query = "SELECT	quiz_id, question, ans1, ans2, ans3, ans4, ans0
				 FROM " . $this->table_name . "
				 WHERE	course_id = ? AND test_id = ?";
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $course_id);
		$stmt->bindParam(2, $test_id);
		$stmt->execute();
		return $stmt;
	
	}
	
	// read all quiz records
	function readOneQuiz(){
		
		$query = " SELECT c.course_id, quiz_id , test_id, course_name
		 			FROM std_takes, std_quiz as c
					JOIN std_course as t
					WHERE std_takes.course_id =  c.course_id AND
					user_id = ? AND
					status  = 1 AND
					t.course_id = c.course_id
					GROUP BY c.course_id";
	 
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
	 
		// bind limit clause variables
		$stmt->bindParam(1, $this->user_id);
	 
		// execute query
		$stmt->execute();
	 
		// return values
		return $stmt;
	}
	
	//read one user
	function readOnes(){
		
		$query = "SELECT
					question,
					ans1,
					ans2,
					ans3,
					ans4,
					ans0
				FROM " . $this->table_name . "
				 WHERE
					quiz_id = ?
				LIMIT 0, 1";
	 
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->quiz_id);
		$stmt->execute();
	 
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
	
		$this->question = $row['question'];
		$this->ans1 = $row['ans1'];
		$this->ans2 = $row['ans2'];
		$this->ans3 = $row['ans3'];
		$this->ans4 = $row['ans4'];
		$this->ans0 = $row['ans0'];

	
	}
	
	//Update Mark
	function updateMark($mark, $course_id){
		$query = "UPDATE	std_takes SET practice = ". $mark ."
				 WHERE	course_id = ? AND user_id = ?";
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $course_id);
		$stmt->bindParam(2, $this->user_id);
		$stmt->execute();
	}
	
	//Check Quiz
	function checkQuiz($courseid){
		
		// query to select all user records
		$query = "SELECT practice FROM std_takes
				  WHERE course_id = ".$courseid." AND user_id = ?";
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->user_id);
		$stmt->execute();
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		if( $row['practice'] != 0)
			return true;
		return false;
	}
	

	
	//update user

	function update(){
		$query = "UPDATE
					" . $this->table_name . "
				SET
					ans1 = :ans1,
					ans2 = :ans2,
					ans3 = :ans3,
					ans4 = :ans4,
					ans0 = :ans0,
					question = :question
				WHERE
					quiz_id = :quiz_id";
	 
		$stmt = $this->conn->prepare($query);
	 
		// posted values
		$this->question=htmlspecialchars(strip_tags($this->question));
		$this->ans1=htmlspecialchars(strip_tags($this->ans1));
		$this->ans2=htmlspecialchars(strip_tags($this->ans2));
		$this->ans3=htmlspecialchars(strip_tags($this->ans3));
		$this->ans4=htmlspecialchars(strip_tags($this->ans4));
		$this->ans0=htmlspecialchars(strip_tags($this->ans0));
		$this->quiz_id=htmlspecialchars(strip_tags($this->quiz_id));
	 
		// bind parameters
		$stmt->bindParam(':question', $this->question);
		$stmt->bindParam(':ans1', $this->ans1);
		$stmt->bindParam(':ans2', $this->ans2);
		$stmt->bindParam(':ans3', $this->ans3);
		$stmt->bindParam(':ans4', $this->ans4);
		$stmt->bindParam(':ans0', $this->ans0);
		$stmt->bindParam(':quiz_id', $this->quiz_id);
	 
		// execute the query
		if($stmt->execute()){
			return true;
		}
	 
		return false;
		 
	}
	
	// delete quiz
	function delete(){
	 	echo "<script>console.log( 'Debug Objects: " . $this->quiz_id . "' );</script>";
		$query = "DELETE FROM " . $this->table_name . " WHERE quiz_id = ?";
		 
		$stmt = $this->conn->prepare($query);
		$stmt->bindParam(1, $this->quiz_id);
	 
		if($result = $stmt->execute()){
			return true;
		}else{
			return false;
		}
	}
	
	// used by select drop-down list
    function read(){
		
        //select all data
        $query = "SELECT
                    quiz_id, quiz_name
                FROM
                    " . $this->table_name . "
                ORDER BY
                    quiz_term DESC";  
 
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
 
        return $stmt;
    }
	// used by select drop-down list
    function readUserquiz(){
		
        //select all data
        $query = "SELECT
                    user_id, std_quiz.quiz_id, quiz_name
                FROM
                    " . $this->table_name . " , std_takes
                WHERE
					 std_takes.quiz_id = std_quiz.quiz_id AND user_id = ?";  
 
        $stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->user_id);
		
        $stmt->execute();
 
        return $stmt;
    }
	
	// create new quiz take
	function quizTake(){
	 
		// insert query
		$query = "INSERT INTO
					" . $this->table_name . "
				SET
					user_id = :user_id,
					quiz_id = :quiz_id";
	 
		// prepare the query
		$stmt = $this->conn->prepare($query);
	 
		// sanitize
		$this->user_id=htmlspecialchars(strip_tags($this->user_id));
		$this->quiz_id=htmlspecialchars(strip_tags($this->quiz_id));
	 
		// bind the values
		$stmt->bindParam(':user_id', $this->user_id);
		$stmt->bindParam(':quiz_id', $this->quiz_id);

	 
		// execute the query, also check if query was successful
		if($stmt->execute()){
			return true;
		}else{
			$this->showError($stmt);
			return false;
		}
	 
	}
	
	// used for paging users
	public function countAll(){
	 
		// query to select all user records
		$query = "SELECT quiz_id FROM " . $this->table_name . "";
	 
		// prepare query statement
		$stmt = $this->conn->prepare($query);
	 
		// execute query
		$stmt->execute();
	 
		// get number of rows
		$num = $stmt->rowCount();
	 
		// return row count
		return $num;
	}
	
}