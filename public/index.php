<?php

// Connect to database
require "../config/db.php";


// Get selected filter from URL
// If no filter is selected, show all tasks
$filter = $_GET['filter'] ?? "all";


// Base SQL query
$query = "SELECT * FROM tasks";


// Apply filters based on user selection
if($filter == "Completed"){

    $query .= " WHERE status='Completed'";

}

elseif($filter == "Pending"){

    $query .= " WHERE status='Pending'";

}

elseif($filter == "High"){

    $query .= " WHERE priority='High'";

}

elseif($filter == "Medium"){

    $query .= " WHERE priority='Medium'";

}

elseif($filter == "Low"){

    $query .= " WHERE priority='Low'";

}


// Display latest tasks first
$query .= " ORDER BY id DESC";


// Run database query
$result = $conn->query($query);

?>



<!-- Include website header -->
<?php include "../includes/header.php"; ?>


<!-- Search input -->
<input 
id="search"
placeholder="Search tasks..."
>


<!-- Filter dropdown -->
<select id="filter">

<option value="all">
All Tasks
</option>


<option value="Completed"
<?=($filter=="Completed")?"selected":""?>>
Completed
</option>


<option value="Pending"
<?=($filter=="Pending")?"selected":""?>>
Pending
</option>


<option value="High"
<?=($filter=="High")?"selected":""?>>
High Priority
</option>


<option value="Medium"
<?=($filter=="Medium")?"selected":""?>>
Medium Priority
</option>


<option value="Low"
<?=($filter=="Low")?"selected":""?>>
Low Priority
</option>

</select>



<!-- Task display area -->
<div id="tasks">


<?php

// Display each task from database
while($row = $result->fetch_assoc()){


?>


<!-- Single task card -->
<div class="card">


<h2>

<?=htmlspecialchars($row['task_name'])?>

</h2>



<p>
<strong>Type:</strong>
<?=htmlspecialchars($row['type'])?>
</p>



<p>
<strong>Priority:</strong>
<?=htmlspecialchars($row['priority'])?>
</p>



<p>
<strong>Status:</strong>
<?=htmlspecialchars($row['status'])?>
</p>



<p>
<strong>Due Date:</strong>
<?=htmlspecialchars($row['due_date'])?>
</p>



<p>
<strong>Due Time:</strong>
<?=htmlspecialchars($row['due_time'])?>
</p>



<!-- Edit and delete buttons -->
<div class="actions">


<a href="edit.php?id=<?=$row['id']?>">
Edit
</a>


<a href="delete.php?id=<?=$row['id']?>">
Delete
</a>


</div>


</div>



<?php

}

// End task loop

?>


</div>



<!-- Ajax search and filter script -->
<script src="../assets/js/script.js"></script>



<!-- Include website footer -->
<?php include "../includes/footer.php"; ?>