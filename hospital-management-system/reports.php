<?php

session_start();

include("config/db.php");

$totalPatients = $conn->query(
"SELECT COUNT(*) AS total FROM patients"
)->fetch_assoc()['total'];

$totalDoctors = $conn->query(
"SELECT COUNT(*) AS total FROM doctors"
)->fetch_assoc()['total'];

$totalAppointments = $conn->query(
"SELECT COUNT(*) AS total FROM appointments"
)->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Hospital Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Hospital Reports</h2>

<table class="table table-bordered">

<tr>
<th>Total Patients</th>
<td><?php echo $totalPatients; ?></td>
</tr>

<tr>
<th>Total Doctors</th>
<td><?php echo $totalDoctors; ?></td>
</tr>

<tr>
<th>Total Appointments</th>
<td><?php echo $totalAppointments; ?></td>
</tr>

</table>

<a href="dashboard.php" class="btn btn-primary">
Back to Dashboard
</a>

</div>

</body>
</html>