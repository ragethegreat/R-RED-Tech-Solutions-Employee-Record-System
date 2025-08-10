<?php
include('dbcon.php');

if(isset($_POST['add_record'])){
   
    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $age = $_POST['age'];
    $course = $_POST['course'];

    if($f_name == "" || empty($f_name)){
        header('location:index.php?message=Please fill in first name!');
    }

   else {

    $query = "INSERT INTO students (`first_name`, `last_name`, `age`, `course`) 
              VALUES ('$f_name', '$l_name', '$age', '$course')"; 

    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Query Failed: " . mysqli_error($connection));

    } 
    else {
        header('location:index.php?insert_msg=Data has been added successfully!');
    }
}




}




?>