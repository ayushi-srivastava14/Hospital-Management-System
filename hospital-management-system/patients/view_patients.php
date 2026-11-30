<?php

include("../config/db.php");

?>

<!DOCTYPE html>
<html>

<head>

<title>Patients Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="container mt-4">

<h2>
<i class="bi bi-people-fill"></i>
Patients Management
</h2>

<a href="add_patient.php"
class="btn btn-success mb-3">

<i class="bi bi-plus-circle"></i>
Add Patient

</a>

<h3 class="mb-3">
<i class="bi bi-clipboard2-pulse"></i>
Patient Records
</h3>

<form method="GET" class="mb-3">

<input
type="text"
name="search"
class="form-control"
placeholder="🔍 Search Patient"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

</form>

<table class="table table-striped table-hover shadow bg-white">

<tr class="table-primary">
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Disease</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = $_GET['search'];

    $result = $conn->query(
    "SELECT * FROM patients
     WHERE patient_name LIKE '%$search%'"
    );

}else{

    $result = $conn->query(
    "SELECT * FROM patients"
    );

}

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['patient_id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['disease']; ?></td>

<td><?php echo $row['status']; ?></td>
<td>

<a href="edit_patient.php?id=<?php echo $row['patient_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_patient.php?id=<?php echo $row['patient_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this patient?');">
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