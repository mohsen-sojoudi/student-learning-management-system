<?php



class Exercise{



     // database connection and table name

    private $conn;

    private $table_name = "std_exercise";

 

    // object properties

    public $exercise_id;

    public $exercise_name;

    public $exercise_path;

    public $user_id;

    public $course_id;

 

    

	// constructor

    public function __construct($db){

        $this->conn = $db;

    }

	

	// check if given course exist in the database

	function exerciseExists(){

	 

		// query to check if email exists

		$query = "SELECT course_id, user_id, exercise_name

				FROM " . $this->table_name . "

				WHERE course_id = ? AND user_id = ? AND exercise_name = ?

				LIMIT 0,1";

	 

		// prepare the query

		$stmt = $this->conn->prepare( $query );

	 

		// sanitize

		$this->course_id=htmlspecialchars(strip_tags($this->course_id));

		$this->user_id=htmlspecialchars(strip_tags($this->user_id));

		$this->exercise_name=htmlspecialchars(strip_tags($this->exercise_name));

	 

		// bind given exercise value

		$stmt->bindParam(1, $this->course_id);

		$stmt->bindParam(2, $this->user_id);

		$stmt->bindParam(3, $this->exercise_name);

	 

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

			$this->exercise_name = $row['exercise_name'];

			$this->user_id = $row['user_id'];

			

	 

			// return true because course exists in the database

			return true;

		}

	 

		// return false if email does not exist in the database

		return false;

	}

	

	

	// create new exercise record

	function create(){

	 

		// insert query

		$query = "INSERT INTO

					" . $this->table_name . "

				SET

					exercise_name = :exercise_name,

					exercise_path = :exercise_path,

					user_id = :user_id,

					course_id = :course_id";

	 

		// prepare the query

		$stmt = $this->conn->prepare($query);

	 

		// sanitize

		$this->exercise_name=htmlspecialchars(strip_tags($this->exercise_name));

		$this->exercise_path=htmlspecialchars(strip_tags($this->exercise_path));

		$this->user_id=htmlspecialchars(strip_tags($this->user_id));

		$this->course_id=htmlspecialchars(strip_tags($this->course_id));

	 	$mypath = htmlspecialchars(strip_tags($this->course_id)).'/exercises/'

				 .htmlspecialchars(strip_tags($this->user_id)).'/'

				 .htmlspecialchars(strip_tags($this->exercise_path));

		

		// bind the values

		$stmt->bindParam(':exercise_name', $this->exercise_name);

		$stmt->bindParam(':exercise_path', $mypath);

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

	

	//update exercise

	function updateExercise(){

		$query = "UPDATE

					" . $this->table_name . "

				SET

					exercise_name = :exercise_name,

					exercise_path = :exercise_path,

				WHERE

					course_id = :course_id AND user_id = :user_id";

	 

		$stmt = $this->conn->prepare($query);

	 

		// posted values

		$this->exercise_name=htmlspecialchars(strip_tags($this->exercise_name));

		$this->exercise_path=htmlspecialchars(strip_tags($this->exercise_path));

		$this->user_id=htmlspecialchars(strip_tags($this->user_id));

		$this->course_id=htmlspecialchars(strip_tags($this->course_id));

	 

		// bind parameters

		$stmt->bindParam(':exercise_name', $this->exercise_name);

		$stmt->bindParam(':exercise_path', $this->exercise_path);

		$stmt->bindParam(':user_id', $this->user_id);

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

	function uploadExercise(){

	 

		$result_message="";

	 

		// now, if image is not empty, try to upload the image

		if($this->exercise_path){

	 

			// sha1_file() function is used to make a unique file name

			$target_directory = "../uploads/lectures/".$this->course_id.'/exercises/'.$this->user_id.'/';

			$target_file = $target_directory . $this->exercise_path;

			$file_type = pathinfo($target_file, PATHINFO_EXTENSION);

	 

			// error message is empty

			$file_upload_error_messages="";

			

			 

			// make sure certain file types are allowed

			$allowed_file_types=array("jpg", "jpeg", "png", "gif", "pdf", "doc", "docx", "ppt", "pptx", "zip", "rar" );

			if(!in_array($file_type, $allowed_file_types)){

				$file_upload_error_messages.="<div>فقط فایل با فرمت های JPG, JPEG, PNG, GIF, PDF, PPT, PPTX, DOC, DOCX, ZIP, RAR مجاز می باشد.</div>";

			}

			 

			// make sure file does not exist

			if(file_exists($target_file)){

				unlink($target_file); 

				move_uploaded_file($_FILES["exercise_path"]["tmp_name"], $target_file);

				$file_upload_error_messages.="<div>فایل موردنظر موجود بود! لذا فایل جدید جایگزین گردید.</div>".$_FILES["exercise_path"]["tmp_name"].'-'.$target_file;

			}

			 

			// make sure submitted file is not too large, can't be larger than 3 MB

			if($_FILES['exercise_path']['size'] > (4096000)){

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

				if(move_uploaded_file($_FILES["exercise_path"]["tmp_name"], $target_file)){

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

	

	// read all exercise records

	function readAll(){

	 

		// query to read all course records, with limit clause for pagination

		$query = "SELECT

					exercise_id,

					exercise_name,

					exercise_path,

					user_id,

					course_id

				FROM " . $this->table_name . "

				ORDER BY course_id DESC";

	 

		// prepare query statement

		$stmt = $this->conn->prepare( $query );

	 	 

		// execute query

		$stmt->execute();

	 

		// return values

		return $stmt;

	}

	

	// read all exercise records

	function readOneExe(){

	 

		// query to read all course records, with limit clause for pagination

		$query = "SELECT

					exercise_id,

					exercise_name,

					exercise_path,

					user_id,

					course_id

				FROM " . $this->table_name . "

				WHERE user_id = ?

				ORDER BY course_id DESC";

	 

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

	function readOne(){

		

		$query = "SELECT *

				FROM " . $this->table_name . "

				 WHERE

					course_id = ? and user_id = ?";

	 

		$stmt = $this->conn->prepare( $query );

		$stmt->bindParam(1, $this->course_id);

		$stmt->bindParam(2, $this->user_id);

		

		// execute query

		$stmt->execute();

	 

		// return values

		return $stmt;

	

	}

	

	// delete course

	function delete(){



		$query_select = "SELECT * FROM " . $this->table_name . " WHERE exercise_id = ? ";

		

		$stmt_select = $this->conn->prepare($query_select);

		$stmt_select->bindParam(1, $this->exercise_id);

		$stmt_select->execute();

		$row = $stmt_select->fetch(PDO::FETCH_ASSOC);

		$path = '../uploads/lectures/'.$row['exercise_path']; 

		echo "<script>console.log( 'Debug Objects: " . $path . "' );</script>";

		unlink($path);		

		$query = "DELETE FROM " . $this->table_name . " WHERE exercise_id = ? ";

		

		$stmt = $this->conn->prepare($query);

		$stmt->bindParam(1, $this->exercise_id);

	 

		if($result = $stmt->execute()){

			return true;

		}else{

			return false;

		}

	}



	// used for paging users

	public function countAll(){

	 

		// query to select all user records

		$query = "SELECT exercise_id FROM " . $this->table_name . "";

	 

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