<?php

class Material{

 
    // database connection and table name
    private $conn;
    private $table_name = "std_material";
 
    // object properties
    public $mat_id;
    public $mat_name;
    public $mat_path;
    public $mat_type;
    public $course_id;
 
    
	// constructor
    public function __construct($db){
        $this->conn = $db;
    }
	
	// check if given course exist in the database
	function MaterialExists(){
	 
		// query to check if email exists
		$query = "SELECT course_id, mat_name
				FROM " . $this->table_name . "
				WHERE course_id = ? AND mat_name = ?
				LIMIT 0,1";
	 
		// prepare the query
		$stmt = $this->conn->prepare( $query );
	 
		// sanitize
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
		$this->mat_name=htmlspecialchars(strip_tags($this->mat_name));
	 
		// bind given material value
		$stmt->bindParam(1, $this->course_id);
		$stmt->bindParam(2, $this->mat_name);
	 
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
	
	
	// create new material record
	function create(){
	 
		// insert query
		$query = "INSERT INTO
					" . $this->table_name . "
				SET
					mat_name = :mat_name,
					mat_path = :mat_path,
					mat_type = :mat_type,
					course_id = :course_id";
	 
		// prepare the query
		$stmt = $this->conn->prepare($query);
	 
		// sanitize
		$this->mat_name=htmlspecialchars(strip_tags($this->mat_name));
		$this->mat_path=htmlspecialchars(strip_tags($this->mat_path));
		$this->mat_type=htmlspecialchars(strip_tags($this->mat_type));
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
	 	$mypath = htmlspecialchars(strip_tags($this->course_id)).'/'.htmlspecialchars(strip_tags($this->mat_path));
		
		// bind the values
		$stmt->bindParam(':mat_name', $this->mat_name);
		$stmt->bindParam(':mat_path', $mypath);
		$stmt->bindParam(':mat_type', $this->mat_type);
		$stmt->bindParam(':course_id', $this->course_id);
	 
		// execute the query, also check if query was successful
		if($stmt->execute()){
			return true;
		}else{
			$this->showError($stmt);
			return false;
		}
	 
	}
	
	//update material
	function updateMaterial(){
		$query = "UPDATE
					" . $this->table_name . "
				SET
					mat_name = :mat_name,
					mat_path = :mat_path,
					mat_type = :mat_type
				WHERE
					course_id = :course_id";
	 
		$stmt = $this->conn->prepare($query);
	 
		// posted values
		$this->mat_name=htmlspecialchars(strip_tags($this->mat_name));
		$this->mat_path=htmlspecialchars(strip_tags($this->mat_path));
		$this->mat_type=htmlspecialchars(strip_tags($this->mat_type));
		$this->course_id=htmlspecialchars(strip_tags($this->course_id));
	 
		// bind parameters
		$stmt->bindParam(':mat_name', $this->mat_name);
		$stmt->bindParam(':mat_path', $this->mat_path);
		$stmt->bindParam(':mat_type', $this->mat_type);
		$stmt->bindParam(':course_id', $this->course_id);
	 
		// execute the query
		if($stmt->execute()){
			return true;
		}
	 
		return false;
		 
	}

	//show error
	public function showError($stmt){
		echo "<pre>";
			print_r($stmt->errorInfo());
		echo "</pre>";
	}
	
		// will upload image file to server
	function uploadMaterial(){
	 
		$result_message="";
	 
		// now, if image is not empty, try to upload the image
		if($this->mat_path){
	 
			// sha1_file() function is used to make a unique file name
			$target_directory = "../uploads/lectures/".$this->course_id.'/';
			$target_file = $target_directory . $this->mat_path;
			$file_type = pathinfo($target_file, PATHINFO_EXTENSION);
	 
			// error message is empty
			$file_upload_error_messages="";
			
			 
			// make sure certain file types are allowed
			$allowed_file_types=array("jpg", "jpeg", "png", "gif", "pdf", "doc", "docx", "ppt", "pptx" );
			if(!in_array($file_type, $allowed_file_types)){
				$file_upload_error_messages.="<div>فقط فایل با فرمت های JPG, JPEG, PNG, GIF, PDF, PPT, PPTX, DOC, DOCX مجاز می باشد.</div>";
			}
			 
			// make sure file does not exist
			if(file_exists($target_file)){
				unlink($target_file); move_uploaded_file($_FILES["mat_path"]["tmp_name"], $target_file);
				$file_upload_error_messages.="<div>فایل موردنظر موجود بود! لذا فایل جدید جایگزین گردید.</div>";
			}
			 
			// make sure submitted file is not too large, can't be larger than 3 MB
			if($_FILES['mat_path']['size'] > (2048000)){
				$file_upload_error_messages.="<div>حجم فایل ارسالی نباید از 3 مگابات بیشتر باشد.</div>";
			}
			 
			// make sure the 'uploads' folder exists
			// if not, create it
			if(!is_dir($target_directory)){
				mkdir($target_directory, 0777, true);
			}
			
			// if $file_upload_error_messages is still empty
			if(empty($file_upload_error_messages)){
				// it means there are no errors, so try to upload the file
				if(move_uploaded_file($_FILES["mat_path"]["tmp_name"], $target_file)){
					// it means photo was uploaded
				}else{
					$result_message.="<div class='alert alert-danger'>";
						$result_message.="<div>عدم توانایی در بارگزاری فایل</div>";
						$result_message.="<div>در مسیر بارگزاری فایل دقت نمایید.</div>";
					$result_message.="</div>";
				}
			}
			 
			// if $file_upload_error_messages is NOT empty
			else{
				// it means there are some errors, so show them to user
				$result_message.="<div class='alert alert-danger'>";
					$result_message.="{$file_upload_error_messages}";
				$result_message.="</div>";
			}			
		}
		return $result_message;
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
	
	// read all material records
	function readAll(){
	 
		// query to read all course records, with limit clause for pagination
		$query = "SELECT
					mat_id,
					mat_name,
					mat_path,
					mat_type,
					course_id
				FROM " . $this->table_name . "
				ORDER BY course_id DESC ";
	 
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
					mat_id,
					mat_name,
					mat_path,
					mat_type,
					course_id
				FROM " . $this->table_name . "
				 WHERE
					course_id = ?";
	 
		$stmt = $this->conn->prepare( $query );
		$stmt->bindParam(1, $this->course_id);
		$stmt->execute();
	 
		// return values
		return $stmt;
	
	}
	
	// delete course
	function delete(){

		$query_select = "SELECT * FROM " . $this->table_name . " WHERE mat_id = ? ";
		
		$stmt_select = $this->conn->prepare($query_select);
		$stmt_select->bindParam(1, $this->mat_id);
		$stmt_select->execute();
		$row = $stmt_select->fetch(PDO::FETCH_ASSOC);
		$path = '../uploads/lectures/'.$row['mat_path']; unlink($path);		
		
		$query = "DELETE FROM " . $this->table_name . " WHERE mat_id = ? ";
		
		$stmt = $this->conn->prepare($query);
		$stmt->bindParam(1, $this->mat_id);
	 
		if($result = $stmt->execute()){
			return true;
		}else{
			return false;
		}
	}
	
	public function deleteDir($dirPath) {
		if (! is_dir($dirPath)) {
			throw new InvalidArgumentException("$dirPath must be a directory");
		}
		if (substr($dirPath, strlen($dirPath) - 1, 1) != '/') {
			$dirPath .= '/';
		}
		$files = glob($dirPath . '*', GLOB_MARK);
		foreach ($files as $file) {
			if (is_dir($file)) {
				self::deleteDir($file);
			} else {
				unlink($file);
			}
		}
		rmdir($dirPath);
	}

	// used for paging users
	public function countAll(){
	 
		// query to select all user records
		$query = "SELECT mat_id FROM " . $this->table_name . "";
	 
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