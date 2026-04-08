<?php
require_once("db.php");

//update record
if(isset($_POST["Id"])){
    extract($_POST);
    
    $sql = " UPDATE service set $Name=$Name, 
             WHERE $Id=$Id ";
    

    if ($conn->query($sql) === TRUE) {
  echo "Record updated successfully";

       
    } 
    else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}