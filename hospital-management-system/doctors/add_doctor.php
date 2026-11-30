<?php

include("../config/db.php");

if(isset($_POST['doctor_name'])){

    $doctor_name = $_POST['doctor_name'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $status = $_POST['status'];

    $sql = "INSERT INTO doctors
    (doctor_name,specialization,qualification,experience,contact,email,status)
    VALUES
    ('$doctor_name','$specialization','$qualification','$experience','$contact','$email','$status')";

    if($conn->query($sql)){
        echo "<script>alert('Doctor Added Successfully');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Doctor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Doctor</h2>

<form method="POST">

<div class="mb-3">
<label>Doctor Name</label>
<input type="text" name="doctor_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Specialization</label>
<input type="text" name="specialization" class="form-control">
</div>

<div class="mb-3">
<label>Qualification</label>
<input type="text" name="qualification" class="form-control">
</div>

<div class="mb-3">
<label>Experience (Years)</label>
<input type="number" name="experience" class="form-control">
</div>

<div class="mb-3">
<label>Contact</label>
<input type="text" name="contact" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option>Available</option>
<option>Unavailable</option>
</select>
</div>

<button class="btn btn-primary">
Save Doctor
</button>

</form>

</div>

</body>
</html>