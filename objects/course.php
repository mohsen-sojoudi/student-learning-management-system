<?php
// 'course' object
class Course{
 
    // database connection and table name
    private $conn;
    private $table_name = "std_course";
 
    // object properties
    public $id;
    public $course_name;
    public $course_term;
    public $course_code;
 
    // constructor
    public function __construct($db){
        $this->conn = $db;
    }
	
	// check if given email exist in the database
	function courseExists(){
	 
		// query to check if email exists
		$query = "SELECT course_id, course_code
				FROM " . $this->table_name . "
				WHERE course_code = ? 
				LIMIT 0,1";
	 
		// prepare the query
		$stmt = $this->conn->prepare( $query );
	 
		// sanitize
		$this->course_code=htmlspecialchars(strip_tags($this->course_code));
	 
		// bind given email value
		$stmt->bindParam(1, $this->course_code);
	
		// execute the query
		$stmt->execute();
	 
		// get number of rows
		$num = $stmt->rowCount();
	 
		// if email exists, assign values to object properties for easy access and use for php sessions
		if($num>0){
	 
			// get record details / values
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
	 
			// assign values to object properties
			$this->id = $row['course_id'];
	 
			// return true because course exists in the database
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
					course_name = :course_name,
					course_term = :course_term,
					course_code = :course_code";
	 
		// prepare the query
		$stmt = $this->conn->prepare($query);
	 
		// sanitize
		$this->course_name=htmlspecialchars(strip_tags($this->course_name));
		$this->course_term=htmlspecialchars(strip_tags($this->course_term));
		$this->course_code=htmlspecialchars(strip_tags($this->course_code));
	 
		// bind the values
		$stmt->bindParam(':course_name', $this->course_name);
		$stmt->bindParam(':course_term', $this->course_term);
		$stmt->bindParam(':course_code', $this->course_code);

	 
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
	
	
	// used to read course name by its ID
	function readName(){
	    
		$query = "SELECT course_name FROM " . $this->table_name . " WHERE course_id = ? limit 0,1";
	 
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->id);
		$stmt->execute();
	 
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		 
		$this->course_name = $row['course_name'];
	}
	
	// read all user records
	function readAll(){
	 
		// query to read all course records, with limit clause for pagination
		$query = " SELECT c.course_id, c.course_name, c.course_term, c.course_code, count(t.course_id) as total
					FROM " . $this->table_name . " as c
					LEFT JOIN std_takes as t USING(course_id)
					GROUP BY c.course_id";
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
	 
		// execute query
		$stmt->execute();
	 
		// return values
		return $stmt;
	}
	//read one user
	function readOne(){
		
		$query = "SELECT
					course_id,
					course_name,
					course_term,
					course_code
				FROM " . $this->table_name . "
				 WHERE
					course_id = ?
				LIMIT 0, 1";
	 
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->course_id);
		$stmt->execute();
	 
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
	
		$this->course_name = $row['course_name'];
		$this->course_term = $row['course_term'];
		$this->course_code = $row['course_code'];
	
	}
	//update user
	function update(){
		$query = "UPDATE
					" . $this->table_name . "
				SET
					course_name = :course_name,
					course_term = :course_term,
					course_code = :course_code
				WHERE
					course_id = :id";
	 
		$stmt = $this->conn->prepare($query);
	 
		// posted values
		$this->course_name=htmlspecialchars(strip_tags($this->course_name));
		$this->course_term=htmlspecialchars(strip_tags($this->course_term));
		$this->course_code=htmlspecialchars(strip_tags($this->course_code));
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
	 
		// bind parameters
		$stmt->bindParam(':course_name', $this->course_name);
		$stmt->bindParam(':course_term', $this->course_term);
		$stmt->bindParam(':course_code', $this->course_code);
		$stmt->bindParam(':id', $this->course_id);
	 
		// execute the query
		if($stmt->execute()){
			return true;
		}
	 
		return false;
		 
	}
	
	// delete course
	function delete(){
	 	echo "<script>console.log( 'Debug Objects: " . $this->course_id . "' );</script>";
		$query = "DELETE FROM " . $this->table_name . " WHERE course_id = ?";
		 
		$stmt = $this->conn->prepare($query);
		$stmt->bindParam(1, $this->course_id);
	 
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
                    course_id, course_name
                FROM
                    " . $this->table_name . "
                ORDER BY
                    course_term DESC";  
 
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
 
        return $stmt;
    }
	// used by select drop-down list
    function readUserCourse(){
		
        //select all data
        $query = "SELECT
                    user_id, std_course.course_id, course_name
                FROM
                    " . $this->table_name . " , std_takes
                WHERE
					 std_takes.course_id = std_course.course_id AND user_id = ?";  
 
        $stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->user_id);
		
        $stmt->execute();
 
        return $stmt;
    }
	
	// create new course take
	function courseTake(){
	 
		// insert query
		$query = "INSERT INTO
					" . $this->table_name . "
				SET
					user_id = :user_id,
					course_id = :course_id";
	 
		// prepare the query
		$stmt = $this->conn->prepare($query);
	 
		// sanitize
		$this->user_id=htmlspecialchars(strip_tags($this->user_id));
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
	 
		// bind the values
		$stmt->bindParam(':user_id', $this->user_id);
		$stmt->bindParam(':course_id', $this->course_id);

	 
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
		$query = "SELECT course_id FROM " . $this->table_name . "";
	 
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