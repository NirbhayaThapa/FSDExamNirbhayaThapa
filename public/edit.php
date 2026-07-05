<?php
// include database connection
require "../config/db.php";

// identify which task to edit
$id=$_GET['id'];

// fetch existing task details from database
$data=$conn->query(

"SELECT * FROM tasks WHERE id=$id"

)->fetch_assoc();


// check whether update button clicked or not 
if(isset($_POST['update'])){

// prepare update sql query and update existing task information
// prevent sql injection	
$stmt=$conn->prepare(

"UPDATE tasks SET
task_name=?,
type=?,
priority=?,
status=?,
due_date=?,
due_time=?
WHERE id=?"

);

// bind form values with sql placeholders
$stmt->bind_param(

"ssssssi",

$_POST['task_name'],

$_POST['type'],

$_POST['priority'],

$_POST['status'],

$_POST['due_date'],

$_POST['due_time'],

$id

);


// execute update query and save edited task information to database
$stmt->execute();

// redirect user back to task list
header("Location:index.php");


}

?>


<?php 
// include website headers
include "../includes/header.php"; ?>

<!-- edit task form-->
<form method="POST">


<input name="task_name"
value="<?=$data['task_name']?>">


<input name="type"
value="<?=$data['type']?>">


<!-- Change priority after task is created -->

<select name="priority">


<option 
<?=$data['priority']=="High"?"selected":""?>>

High

</option>


<option 
<?=$data['priority']=="Medium"?"selected":""?>>

Medium

</option>


<option 
<?=$data['priority']=="Low"?"selected":""?>>

Low

</option>


</select>




<!-- Change status after task is created -->

<select name="status">


<option

<?=$data['status']=="Pending"?"selected":""?>

>

Pending

</option>



<option

<?=$data['status']=="Completed"?"selected":""?>

>

Completed

</option>


</select>


<input type="date"
name="due_date"
value="<?=$data['due_date']?>">


<input type="time"
name="due_time"
value="<?=$data['due_time']?>">


<button name="update">

Update

</button>


</form>


<?php 
// include common footers
include "../includes/footer.php"; ?>