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

$totalBills = $conn->query(
"SELECT COUNT(*) AS total FROM bills"
)->fetch_assoc()['total'];

$totalRevenue = $conn->query(
"SELECT SUM(amount) AS total FROM bills"
)->fetch_assoc()['total'];

if(!isset($_SESSION['fullname'])){
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Hospital Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f8fb;
}

.card-box{
    border:none;
    border-radius:15px;
    color:white;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-5px);
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.patient-card{
    background:linear-gradient(135deg,#0d6efd,#4dabf7);
}

.doctor-card{
    background:linear-gradient(135deg,#198754,#20c997);
}

.appointment-card{
    background:linear-gradient(135deg,#dc3545,#fd7e14);
}
.sidebar{
    background:#0d6efd;
    min-height:100vh;
    color:white;
    padding-top:20px;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:12px;
    border-radius:8px;
    margin-bottom:5px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}
</style>
</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">

<div class="text-center mb-3">

<img src="assets/logo.png"
width="80"
class="mb-2">

<h5>
Hospital Management System
</h5>

</div>

<hr>

<a href="dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="patients/view_patients.php">
<i class="bi bi-person-plus"></i>
Patients
</a>

<a href="doctors/view_doctors.php">
<i class="bi bi-person-badge"></i>
Doctors
</a>

<a href="appointments/view_appointments.php">
<i class="bi bi-calendar-check"></i>
Appointments
</a>

<a href="billing/view_bills.php">
<i class="bi bi-receipt"></i>
Billing
</a>

<a href="reports.php">
<i class="bi bi-file-earmark-bar-graph"></i>
Reports
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<div class="col-md-10 p-4">

<div class="d-flex justify-content-between align-items-center">

<div>

<h2>
<i class="bi bi-hospital"></i>
Hospital Management System
</h2>

<p class="text-muted">
Welcome, <?php echo $_SESSION['fullname']; ?>
</p>

</div>

<div>
<span class="badge bg-success fs-6">
Online
</span>
</div>

</div>

<hr>

<div class="row mb-4">

<div class="col-md-3">

<div class="card card-box patient-card">
<div class="card-body text-center">

<i class="bi bi-people-fill fs-1 text-primary"></i>

<h2><?php echo $totalPatients; ?></h2>

<h5>Total Patients</h5>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card card-box doctor-card">
<div class="card-body text-center">

<i class="bi bi-person-badge-fill fs-1 text-success"></i>

<h2><?php echo $totalDoctors; ?></h2>

<h5>Total Doctors</h5>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card card-box appointment-card">
<div class="card-body text-center">

<i class="bi bi-calendar-check fs-1 text-danger"></i>

<h2><?php echo $totalAppointments; ?></h2>

<h5>Appointments</h5>

</div>
</div>

</div>
<div class="col-md-3">

<div class="card card-box bg-dark">
<div class="card-body text-center">

<i class="bi bi-receipt fs-1"></i>

<h2><?php echo $totalBills; ?></h2>

<h5>Total Bills</h5>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card card-box bg-success">
<div class="card-body text-center">

<i class="bi bi-cash-stack fs-1"></i>

<h2>₹<?php echo $totalRevenue; ?></h2>

<h5>Total Revenue</h5>

</div>
</div>

</div>

</div>

<a href="patients/add_patient.php"
class="btn btn-success mb-3">

<i class="bi bi-plus-circle"></i>

Add New Patient

</a>

<hr>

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

<td>

<?php

if($row['status']=="Admitted"){
    echo "<span class='badge bg-success'>Admitted</span>";
}
else{
    echo "<span class='badge bg-danger'>Discharged</span>";
}

?>

</td>
<td>

<a href="patients/edit_patient.php?id=<?php echo $row['patient_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="patients/delete_patient.php?id=<?php echo $row['patient_id']; ?>"
class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>
<hr>

<h3>Recent Patients</h3>

<table class="table table-bordered bg-white">

<tr>
<th>ID</th>
<th>Name</th>
<th>Disease</th>
</tr>

<?php

$recent = $conn->query(
"SELECT * FROM patients
ORDER BY patient_id DESC
LIMIT 5"
);

while($r = $recent->fetch_assoc()){

?>

<tr>

<td><?php echo $r['patient_id']; ?></td>

<td><?php echo $r['patient_name']; ?></td>

<td><?php echo $r['disease']; ?></td>

</tr>

<?php } ?>

</table>

<hr>

<h3>Recent Doctors</h3>

<table class="table table-bordered bg-white">

<tr>
<th>ID</th>
<th>Name</th>
<th>Specialization</th>
</tr>

<?php

$recentDoctors = $conn->query(
"SELECT * FROM doctors
ORDER BY doctor_id DESC
LIMIT 5"
);

while($d = $recentDoctors->fetch_assoc()){

?>

<tr>

<td><?php echo $d['doctor_id']; ?></td>

<td><?php echo $d['doctor_name']; ?></td>

<td><?php echo $d['specialization']; ?></td>

</tr>

<?php } ?>

</table>

<hr>

<h3>Recent Appointments</h3>

<table class="table table-bordered bg-white">

<tr>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php

$recentAppointments = $conn->query(
"SELECT * FROM appointments
ORDER BY appointment_id DESC
LIMIT 5"
);

while($a = $recentAppointments->fetch_assoc()){

?>

<tr>

<td><?php echo $a['patient_name']; ?></td>

<td><?php echo $a['doctor_name']; ?></td>

<td><?php echo $a['appointment_date']; ?></td>

<td><?php echo $a['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>
</body>
</html>