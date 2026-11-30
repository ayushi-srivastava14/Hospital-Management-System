<?php

include("../config/db.php");

?>

<!DOCTYPE html>
<html>

<head>

<title>Appointments Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="container mt-4">

<h2>
<i class="bi bi-calendar-check"></i>
Appointments Management
</h2>

<form method="GET" class="mb-3">

<input
type="text"
name="search"
class="form-control"
placeholder="🔍 Search Appointment by Patient Name"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

</form>

<a href="add_appointment.php"
class="btn btn-success mb-3">

<i class="bi bi-plus-circle"></i>
Add Appointment

</a>

<table class="table table-striped table-hover shadow">

<tr class="table-primary">

<th>ID</th>
<th>Patient Name</th>
<th>Doctor Name</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = $_GET['search'];

    $result = $conn->query(
    "SELECT * FROM appointments
     WHERE patient_name LIKE '%$search%'"
    );

}else{

    $result = $conn->query(
    "SELECT * FROM appointments"
    );

}

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['appointment_id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['doctor_name']; ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td><?php echo $row['appointment_time']; ?></td>

<td>

<?php


if($row['status']=="Scheduled"){
    echo "<span class='badge bg-primary'>Scheduled</span>";
}
elseif($row['status']=="Completed"){
    echo "<span class='badge bg-success'>Completed</span>";
}
else{
    echo "<span class='badge bg-danger'>Cancelled</span>";
}

?>


</td>

<td>

<a href="edit_appointment.php?id=<?php echo $row['appointment_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_appointment.php?id=<?php echo $row['appointment_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this appointment?');">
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