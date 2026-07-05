<?php

// connection to database
require "../config/db.php";

// receive task ID from url
$id=$_GET['id'];

// Delete sql query
//Sql statements to prevent sql injection
$stmt=$conn->prepare(

"DELETE FROM tasks WHERE id=?"

);

// Bind task id to sql query, where i is an integer
$stmt->bind_param("i",$id);

// execute delete query
$stmt->execute();

// redirect back to home page
header("Location:index.php");


?>