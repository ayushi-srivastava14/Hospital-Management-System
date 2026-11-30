<?php

include("../config/db.php");

if(isset($_POST['save'])){

    $patient_name = $_POST['patient_name'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $gender = $_POST['gender'];
    $disease = $_POST['disease'];
    $status = $_POST['status'];

$sql = "INSERT INTO patients
        (patient_name, age, contact, gender, disease, status)
        VALUES
        ('$patient_name','$age','$contact','$gender','$disease','$status')";

    if($conn->query($sql)){
        header("Location: view_patients.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Patient</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Patient</h2>

<form method="POST">

<div class="mb-3">
<label>Patient Name</label>
<input
type="text"
name="patient_name"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Age</label>
<input
type="number"
name="age"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Gender</label>

<select
name="gender"
class="form-control">

<option>Male</option>
<option>Female</option>
<option>Other</option>

</select>
</div>

<div class="mb-3">
<label>Contact Number</label>
<input
type="text"
name="contact"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Disease</label>
<input
type="text"
name="disease"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Status</label>

<select
name="status"
class="form-control">

<option>Admitted</option>
<option>Discharged</option>

</select>

</div>

<button
type="submit"
name="save"
class="btn btn-success">
Save Patient
</button>

<a href="view_patients.php"
class="btn btn-secondary">
Back
</a>

</form>

</div>

</body>
</html>