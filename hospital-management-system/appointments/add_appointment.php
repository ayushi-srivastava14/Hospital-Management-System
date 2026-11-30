<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

if(isset($_POST['patient_name'])){

    $patient_name = $_POST['patient_name'];
    $doctor_name = $_POST['doctor_name'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    $sql = "INSERT INTO appointments
    (patient_name,doctor_name,appointment_date,appointment_time,status)
    VALUES
    ('$patient_name','$doctor_name','$appointment_date','$appointment_time','$status')";

    if($conn->query($sql)){
        echo "<script>alert('Appointment Added Successfully');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Appointment</h2>

<form method="POST">

<div class="mb-3">
<label>Patient Name</label>
<input type="text" name="patient_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Doctor Name</label>
<input type="text" name="doctor_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Date</label>
<input type="date" name="appointment_date" class="form-control" required>
</div>

<div class="mb-3">
<label>Time</label>
<input type="time" name="appointment_time" class="form-control" required>
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option>Scheduled</option>
<option>Completed</option>
<option>Cancelled</option>
</select>
</div>

<button class="btn btn-primary">
Save Appointment
</button>

</form>

</div>

</body>
</html>