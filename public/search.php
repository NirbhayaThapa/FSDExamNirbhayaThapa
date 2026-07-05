<?php

// Database connection
require "../config/db.php";


// Get search text from user
// If search box is empty, it will return all tasks
$q = "%".$_GET['q']."%";


// Get selected filter option
// Default value is all tasks
$filter = $_GET['filter'] ?? "all";


// Base SQL query
$query = "SELECT * FROM tasks WHERE task_name LIKE ?";


// Add filter conditions
if($filter == "Completed"){

    $query .= " AND status='Completed'";

}
elseif($filter == "Pending"){

    $query .= " AND status='Pending'";

}
elseif($filter == "High"){

    $query .= " AND priority='High'";

}
elseif($filter == "Medium"){

    $query .= " AND priority='Medium'";

}
elseif($filter == "Low"){

    $query .= " AND priority='Low'";

}


// Prepare SQL statement
// Prevents SQL injection
$stmt = $conn->prepare($query);


// Bind search value to query
$stmt->bind_param(
    "s",
    $q
);


// Execute query
$stmt->execute();


// Store query result
$result = $stmt->get_result();


// Display matching tasks
while($row = $result->fetch_assoc()){

?>


<!-- Task card -->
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

// End task display loop

?>