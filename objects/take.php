<?php
// 'course' object
class Take{
 
    // database connection and table name
    private $conn;
    private $table_name = "std_takes";
 
    // object properties
    public $user_id;
    public $course_id;
    public $grade_id;
	public $activity;
	public $attendance;
	public $practice;
	public $finals;
	public $total;

 
    // constructor
    public function __construct($db){
        $this->conn = $db;
    }
	
	// check if given email exist in the database
	function takeExists(){
	 
		// query to check if email exists
		$query = "SELECT course_id, user_id
				FROM " . $this->table_name . "
				WHERE course_id = ? AND user_id = ?
				LIMIT 0,1";
	 
		// prepare the query
		$stmt = $this->conn->prepare( $query );
	 
		// sanitize
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
		$this->user_id=htmlspecialchars(strip_tags($this->user_id));
	 
		// bind given email value
		$stmt->bindParam(1, $this->course_id);
		$stmt->bindParam(2, $this->user_id);
	 
		// execute the query
		$stmt->execute();
	 
		// get number of rows
		$num = $stmt->rowCount();
	 
		// if email exists, assign values to object properties for easy access and use for php sessions
		if($num>0){
	 
			// get record details / values
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
	 
			// assign values to object properties
			$this->course_id = $row['course_id'];
	 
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
					course_id = :course_id,
					user_id = :user_id ";

		// prepare the query
		$stmt = $this->conn->prepare($query);
	 
		// sanitize
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
		$this->user_id=htmlspecialchars(strip_tags($this->user_id));
	 
		// bind the values
		$stmt->bindParam(':course_id', $this->course_id);
		$stmt->bindParam(':user_id', $this->user_id);

	 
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
	
	//update grade
	function update(){
	 
		$query = "UPDATE
					" . $this->table_name . "
				SET
					activity = :activity,
					attendance = :attendance,
					practice = :practice,
					finals = :finals
				WHERE
					course_id = :course_id AND
					user_id = :user_id";
	 
		$stmt = $this->conn->prepare($query);
	 
		// posted values
		$this->activity=htmlspecialchars(strip_tags($this->activity));
		$this->attendance=htmlspecialchars(strip_tags($this->attendance));
		$this->practice=htmlspecialchars(strip_tags($this->practice));
		$this->finals=htmlspecialchars(strip_tags($this->finals));
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
		$this->user_id=htmlspecialchars(strip_tags($this->user_id));
	 
		// bind parameters
		$stmt->bindParam(':activity', $this->activity);
		$stmt->bindParam(':attendance', $this->attendance);
		$stmt->bindParam(':practice', $this->practice);
		$stmt->bindParam(':finals', $this->finals);
		
		$stmt->bindParam(':course_id', $this->course_id);
		$stmt->bindParam(':user_id', $this->user_id);
	 
		// execute the query
		if($stmt->execute()){
			return true;
		}
	 
		return false;
		 
	}
	
	// read all user grades
	function readAllGrade($from_record_num, $records_per_page){
	 
		// query to read all course records, with limit clause for pagination
		$query = "SELECT *
				FROM " . $this->table_name . "
				ORDER BY course_id DESC";
	 
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
		
		// bind limit clause variables
		$stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
		$stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
	 
		// execute query
		$stmt->execute();
	 
		// return values
		return $stmt;
	}
	
	// read all user grades
	function readAllGradeOne(){
	 
		// query to read all course records, with limit clause for pagination
		$query = "SELECT *
				FROM " . $this->table_name . "
				WHERE user_id = ?
				ORDER BY course_id DESC";
	 
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
		
		// bind limit clause variables
		$stmt->bindParam(1, $this->user_id, PDO::PARAM_INT);
	 
		// execute query
		$stmt->execute();
	 
		// return values
		return $stmt;
	}
	
		function readAllMat(){
	 
		// query to read all course records, with limit clause for pagination
		$query = "SELECT *
				FROM " . $this->table_name . " , std_material
				WHERE std_material.course_id = std_takes.course_id AND user_id = ?
				ORDER BY std_takes.course_id DESC ";
	 
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
		
		// bind limit clause variables
		$stmt->bindParam(1, $this->user_id, PDO::PARAM_INT);
	 
		// execute query
		$stmt->execute();
	 
		// return values
		return $stmt;
	}
	
	// read all user records
	function readAll($from_record_num, $records_per_page){
	 
		// query to read all course records, with limit clause for pagination
		$query = "SELECT take_id,
						 user_id,
						 course_id,
						 activity,
						 attendance,
						 practice,
						 finals,
						 SUM(activity + attendance + practice + finals) AS total
				FROM " . $this->table_name . "
				WHERE 
					user_id = ?  
				GROUP BY course_id
				ORDER BY course_id DESC
				LIMIT ?, ?";
	 
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
		
		// bind limit clause variables
		$stmt->bindParam(1, $this->user_id, PDO::PARAM_INT);
		$stmt->bindParam(2, $from_record_num, PDO::PARAM_INT);
		$stmt->bindParam(3, $records_per_page, PDO::PARAM_INT);
	 
		// execute query
		$stmt->execute();
	 
		// return values
		return $stmt;
	}
	
	//read user take course
	function readOne(){
		
		$query = "SELECT take_id,
						 user_id,
						 course_id,
						 activity,
						 attendance,
						 practice,
						 finals,
						 SUM(activity + attendance + practice + finals) AS total
				 FROM " . $this->table_name . "
				 WHERE
					user_id = ? AND course_id = ?
				 LIMIT 0, 1";
	 
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->user_id);
		$stmt->bindParam(2, $this->course_id);
		$stmt->execute();
	 	
		$num = $stmt->rowCount();
	 
		// if email exists, assign values to object properties for easy access and use for php sessions
		if($num>0){
	 
			// get record details / values
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
	 
			// assign values to object properties
			$this->activity = $row['activity'];
			$this->attendance = $row['attendance'];
			$this->practice = $row['practice'];
			$this->finals = $row['finals'];
			$this->total = $row['total'];
	 
			// return true because course exists in the database
			return true;
		}
		// return false if email does not exist in the database
		return false;
	
	}
	
	
	// used for paging take
	public function countAll(){
	 
		// query to select all user records
		$query = "SELECT take_id FROM " . $this->table_name . "";
	 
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