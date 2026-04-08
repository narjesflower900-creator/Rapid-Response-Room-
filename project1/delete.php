<?php
require_once("db.php");

//delete record
if(isset($_GET["Id"])){
    extract($_GET);
    
    $sql = " DELETE FROM `emergency side` WHERE Id=$Id";
    
    if ($conn->query($sql) === TRUE) {
     echo "Record deleted successfully"; 
    
    header("location:delete.php");
    } 
    else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


