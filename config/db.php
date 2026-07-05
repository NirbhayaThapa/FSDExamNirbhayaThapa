<?php
// Database server site connection
$host = "localhost";
$user = "np03cs4a240109";
$password = "a1eMXKElu1";
$db = "np03cs4a240109";

// Connect to mysql database
$conn = new mysqli(
 $host,
 $user,
 $password,
 $db
);

// Check if database connection failed or not
if($conn->connect_error){

die("Database connection failed: " . $conn->connect_error);

}


?>