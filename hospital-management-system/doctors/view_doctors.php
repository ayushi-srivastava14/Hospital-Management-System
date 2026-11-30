<?php

include("../config/db.php");

?>

<!DOCTYPE html>
<html>

<head>

<title>Doctors Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="container mt-4">

<h2>
<i class="bi bi-person-badge"></i>
Doctors Management
</h2>

<a href="add_doctor.php"
class="btn btn-success mb-3">

<i class="bi bi-plus-circle"></i>
Add Doctor

</a>

<form method="GET" class="mb-3">

<input
type="text"
name="search"
class="form-control"
placeholder="🔍 Search Doctor"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

</form>

<table class="table table-striped table-hover">

<tr class="table-primary">

<th>ID</th>
<th>Name</th>
<th>Specialization</th>
<th>Qualification</th>
<th>Experience</th>
<th>Contact</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = $_GET['search'];

    $result = $conn->query(
    "SELECT * FROM doctors
     WHERE doctor_name LIKE '%$search%'"
    );

}else{

    $result = $conn->query(
    "SELECT * FROM doctors"
    );

}

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['doctor_id']; ?></td>

<td><?php echo $row['doctor_name']; ?></td>

<td><?php echo $row['specialization']; ?></td>

<td><?php echo $row['qualification']; ?></td>

<td><?php echo $row['experience']; ?></td>

<td><?php echo $row['contact']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="edit_doctor.php?id=<?php echo $row['doctor_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_doctor.php?id=<?php echo $row['doctor_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this doctor?');">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="../dashboard.php"
class="btn btn-secondary">
Back to Dashboard
</a>

</div>

</body>
</html>