<?php
// Database communication file to connect with mysql database
require "../config/db.php";

//Check if form has been submitted
if(isset($_POST['submit'])){

// Prepares sql query and protection against sql injection attacks
$stmt=$conn->prepare(

"INSERT INTO tasks
(task_name,type,priority,status,due_date,due_time)
VALUES(?,?,?,?,?,?)"

);

// Bind user input values to sql query placeholders
$stmt->bind_param(

"ssssss",

$_POST['task_name'],

$_POST['type'],

$_POST['priority'],

$_POST['status'],

$_POST['due_date'],

$_POST['due_time']

);

// Execute insert query
$stmt->execute();


header("Location:index.php");


}


?>

<?php 
// Include common header sections
include "../includes/header.php"; ?>


<h2>Add Task</h2>


<form method="POST">


<input 
name="task_name"
placeholder="Task name"
required>



<input
name="type"
placeholder="Task type"
required>



<<!-- Task priority selection -->

<select name="priority" required>


<option value="">
Select Priority
</option>


<option value="High">
High
</option>


<option value="Medium">
Medium
</option>


<option value="Low">
Low
</option>


</select>



<!-- Task status selection -->

<select name="status" required>


<option value="">
Select Status
</option>


<option value="Pending">
Pending
</option>


<option value="Completed">
Completed
</option>


</select>


<input type="date" name="due_date" required>


<input type="time" name="due_time" required>



<button name="submit">

Add Task

</button>


</form>


<?php
// Include common footer sections
 include "../includes/footer.php"; ?>