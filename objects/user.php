<?php
// 'user' object
class User{
 
    // database connection and table name
    private $conn;
    private $table_name = "std_users";
 
    // object properties
    public $id;
    public $firstname;
    public $lastname;
    public $email;
    public $contact_number;
    public $password;
    public $access_level;
    public $status;
    public $created;
    public $modified;
 
    // constructor
    public function __construct($db){
        $this->conn = $db;
    }
	
	// check if given email exist in the database
	function emailExists(){
	 
		// query to check if email exists
		$query = "SELECT id, firstname, lastname, access_level, password, status
				FROM " . $this->table_name . "
				WHERE email = ?
				LIMIT 0,1";
	 
		// prepare the query
		$stmt = $this->conn->prepare( $query );
	 
		// sanitize
		$this->email=htmlspecialchars(strip_tags($this->email));
	 
		// bind given email value
		$stmt->bindParam(1, $this->email);
	 
		// execute the query
		$stmt->execute();
	 
		// get number of rows
		$num = $stmt->rowCount();
	 
		// if email exists, assign values to object properties for easy access and use for php sessions
		if($num>0){
	 
			// get record details / values
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
	 
			// assign values to object properties
			$this->id = $row['id'];
			$this->firstname = $row['firstname'];
			$this->lastname = $row['lastname'];
			$this->access_level = $row['access_level'];
			$this->password = $row['password'];
			$this->status = $row['status'];
	 
			// return true because email exists in the database
			return true;
		}
	 
		// return false if email does not exist in the database
		return false;
	}
	

	function verify_password($pass){
	 
		// query to check if email exists
		$query = "SELECT id, firstname, lastname, access_level, password, status
				FROM " . $this->table_name . "
				WHERE email = ? AND password = ?
				LIMIT 0,1";
	 
		// prepare the query
		$stmt = $this->conn->prepare( $query );
	 
		// sanitize
		$this->email=htmlspecialchars(strip_tags($this->email));
	 
		// bind given email value
		$stmt->bindParam(1, $this->email);
		$stmt->bindParam(2, $pass);
	 
		// execute the query
		$stmt->execute();
	 
		// get number of rows
		$num = $stmt->rowCount();
	 
		// if email exists, assign values to object properties for easy access and use for php sessions
		if($num>0){ 
			return true;
		}
	 
		// return false if email does not exist in the database
		return false;
	}
	

	
	
	
	// create new user record
	function create(){
	 
		// to get time stamp for 'created' field
		$this->created=date('Y-m-d H:i:s');
	 
		// insert query
		$query = "INSERT INTO
					" . $this->table_name . "
				SET
					firstname = :firstname,
					lastname = :lastname,
					email = :email,
					contact_number = :contact_number,
					password = :password,
					access_level = :access_level,
					status = :status,
					created = :created";
	 
		// prepare the query
		$stmt = $this->conn->prepare($query);
	 
		// sanitize
		$this->firstname=htmlspecialchars(strip_tags($this->firstname));
		$this->lastname=htmlspecialchars(strip_tags($this->lastname));
		$this->email=htmlspecialchars(strip_tags($this->email));
		$this->contact_number=htmlspecialchars(strip_tags($this->contact_number));
		$this->password=htmlspecialchars(strip_tags($this->password));
		$this->access_level=htmlspecialchars(strip_tags($this->access_level));
		$this->status=htmlspecialchars(strip_tags($this->status));
	 
		// bind the values
		$stmt->bindParam(':firstname', $this->firstname);
		$stmt->bindParam(':lastname', $this->lastname);
		$stmt->bindParam(':email', $this->email);
		$stmt->bindParam(':contact_number', $this->contact_number);
	 
		// hash the password before saving to database
		$password_hash = sha1($this->password);
		$stmt->bindParam(':password', $password_hash);
	 
		$stmt->bindParam(':access_level', $this->access_level);
		$stmt->bindParam(':status', $this->status);
		$stmt->bindParam(':created', $this->created);
	 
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
	
	// used to read user name by its ID
	function readName(){
	    
		$query = "SELECT firstname, lastname FROM " . $this->table_name . " WHERE id = ? limit 0,1";
	 
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->id);
		$stmt->execute();
	 
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
		 
		$this->firstname = $row['firstname'];
		$this->lastname = $row['lastname'];
	}
	
	// read all user records
	function readAll(){
	 
		// query to read all user records, with limit clause for pagination
		$query = "SELECT
					id,
					firstname,
					lastname,
					email,
					contact_number,
					access_level,
					created
				FROM " . $this->table_name . "
				ORDER BY id DESC";
	 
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
				id,
				firstname,
				lastname,
				email,
				password,
				contact_number,
				access_level,
				created
			FROM " . $this->table_name . "
			 WHERE
                id = ?
			LIMIT 0, 1";
 
    $stmt = $this->conn->prepare( $query );
    $stmt->bindParam(1, $this->id);
    $stmt->execute();
 
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $this->firstname = $row['firstname'];
    $this->lastname = $row['lastname'];
    $this->email = $row['email'];
    $this->password = $row['password'];
    $this->contact_number = $row['contact_number'];
    $this->access_level = $row['access_level'];
    $this->created = $row['created'];
	
	}
	//update user
	function update(){
	 
		$query = "UPDATE
					" . $this->table_name . "
				SET
					firstname = :firstname,
					lastname = :lastname,
					email = :email,
					contact_number = :contact_number,
					password = :password,
					access_level  = :access_level
				WHERE
					id = :id";
	 
		$stmt = $this->conn->prepare($query);
	 
		// posted values
		$this->firstname=htmlspecialchars(strip_tags($this->firstname));
		$this->lastname=htmlspecialchars(strip_tags($this->lastname));
		$this->email=htmlspecialchars(strip_tags($this->email));
		$this->contact_number=htmlspecialchars(strip_tags($this->contact_number));
		$this->access_level=htmlspecialchars(strip_tags($this->access_level));
		$this->id=htmlspecialchars(strip_tags($this->id));
	 
		// bind parameters
		$stmt->bindParam(':firstname', $this->firstname);
		$stmt->bindParam(':lastname', $this->lastname);
		$stmt->bindParam(':email', $this->email);
		$stmt->bindParam(':contact_number', $this->contact_number);

		// hash the password before saving to database
		$password_hash = sha1($this->password);
		$stmt->bindParam(':password', $password_hash);
		
		$stmt->bindParam(':access_level', $this->access_level);
		$stmt->bindParam(':id', $this->id);
	 
		// execute the query
		if($stmt->execute()){
			return true;
		}
	 
		return false;
		 
	}
	
	// delete user
	function delete(){
	 
		$query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
		 
		$stmt = $this->conn->prepare($query);
		$stmt->bindParam(1, $this->id);
	 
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
                    access_level
                FROM
                    " . $this->table_name . "
				GROUP BY
					access_level
				ORDER BY
                    access_level";  
 
        $stmt = $this->conn->prepare( $query );
        $stmt->execute();
 
        return $stmt;
    }
	
	// used for paging users
	public function countAll(){
	 
		// query to select all user records
		$query = "SELECT id FROM " . $this->table_name . "";
	 
		// prepare query statement
		$stmt = $this->conn->prepare($query);
	 
		// execute query
		$stmt->execute();
	 
		// get number of rows
		$num = $stmt->rowCount();
	 
		// return row count
		return $num;
	}
	// read products by search term
	public function search($search_term, $from_record_num, $records_per_page){
	 
		// select query
		$query = "SELECT
					c.name as category_name, p.id, p.name, p.description, p.price, p.category_id, p.created
				FROM
					" . $this->table_name . " p
					LEFT JOIN
						categories c
							ON p.category_id = c.id
				WHERE
					p.name LIKE ? OR p.description LIKE ?
				ORDER BY
					p.name ASC
				LIMIT
					?, ?";
	 
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
	 
		// bind variable values
		$search_term = "%{$search_term}%";
		$stmt->bindParam(1, $search_term);
		$stmt->bindParam(2, $search_term);
		$stmt->bindParam(3, $from_record_num, PDO::PARAM_INT);
		$stmt->bindParam(4, $records_per_page, PDO::PARAM_INT);
	 
		// execute query
		$stmt->execute();
	 
		// return values from database
		return $stmt;
	}
 
	public function countAll_BySearch($search_term){
	 
		// select query
		$query = "SELECT
					COUNT(*) as total_rows
				FROM
					" . $this->table_name . " p
					LEFT JOIN
						categories c
							ON p.category_id = c.id
				WHERE
					p.name LIKE ?";
	 
		// prepare query statement
		$stmt = $this->conn->prepare( $query );
	 
		// bind variable values
		$search_term = "%{$search_term}%";
		$stmt->bindParam(1, $search_term);
	 
		$stmt->execute();
		$row = $stmt->fetch(PDO::FETCH_ASSOC);
	 
		return $row['total_rows'];
	}
	
}