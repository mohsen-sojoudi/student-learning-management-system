<?php
// check if logged in as admin
include_once "login_checker.php";

// check if value was posted
if($_POST){
 
    // include database and object file
    include_once '../config/database.php';
    include_once '../objects/exercise.php';
 
    // get database connection
    $database = new Database();
    $db = $database->getConnection();
 
    // prepare user object
    $exercise = new Exercise($db);
     echo $_POST['object_id'];
    // set user id to be deleted
    $exercise->exercise_id = $_POST['object_id'];
     
    // delete the user
    if($exercise->delete()){
        echo "Object was deleted.";
    }
     
    // if unable to delete the user
    else{
        echo "Unable to delete object.";
    }
}
?>