<?php

include("../config/db.php");

if(isset($_POST['appointment_id'])){

    $id = $_POST['appointment_id'];
    $patient_name = $_POST['patient_name'];
    $doctor_name = $_POST['doctor_name'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    $sql = "UPDATE appointments
            SET patient_name='$patient_name',
                doctor_name='$doctor_name',
                appointment_date='$appointment_date',
                appointment_time='$appointment_time',
                status='$status'
            WHERE appointment_id='$id'";

    if($conn->query($sql)){
        header("Location: view_appointments.php");
        exit();
    }
}

$id = $_GET['id'];

$result = $conn->query(
"SELECT * FROM appointments WHERE appointment_id='$id'"
);

$appointment = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Appointment</h2>

<form method="POST">

<input
type="hidden"
name="appointment_id"
value="<?php echo $appointment['appointment_id']; ?>">

<div class="mb-3">
<label>Patient Name</label>
<input
type="text"
name="patient_name"
class="form-control"
value="<?php echo $appointment['patient_name']; ?>">
</div>

<div class="mb-3">
<label>Doctor Name</label>
<input
type="text"
name="doctor_name"
class="form-control"
value="<?php echo $appointment['doctor_name']; ?>">
</div>

<div class="mb-3">
<label>Date</label>
<input
type="date"
name="appointment_date"
class="form-control"
value="<?php echo $appointment['appointment_date']; ?>">
</div>

<div class="mb-3">
<label>Time</label>
<input
type="time"
name="appointment_time"
class="form-control"
value="<?php echo $appointment['appointment_time']; ?>">
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option value="Scheduled"
<?php if($appointment['status']=="Scheduled") echo "selected"; ?>>
Scheduled
</option>

<option value="Completed"
<?php if($appointment['status']=="Completed") echo "selected"; ?>>
Completed
</option>

<option value="Cancelled"
<?php if($appointment['status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>

</select>

</div>

<button class="btn btn-primary">
Update Appointment
</button>

</form>

</div>

</body>
</html>