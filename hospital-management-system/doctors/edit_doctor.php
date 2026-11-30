<?php

include("../config/db.php");

if(isset($_POST['doctor_id'])){

    $id = $_POST['doctor_id'];
    $name = $_POST['doctor_name'];
    $specialization = $_POST['specialization'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];

    $sql = "UPDATE doctors
            SET doctor_name='$name',
                specialization='$specialization',
                qualification='$qualification',
                experience='$experience'
            WHERE doctor_id='$id'";

    if($conn->query($sql)){
        header("Location: view_doctors.php");
        exit();
    }
}

$id = $_GET['id'];

$result = $conn->query(
"SELECT * FROM doctors WHERE doctor_id='$id'"
);

$doctor = $result->fetch_assoc();

?>


<!DOCTYPE html>
<html>

<head>

<title>Edit Doctor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Doctor</h2>

<form method="POST">

<input type="hidden"
name="doctor_id"
value="<?php echo $doctor['doctor_id']; ?>">

<div class="mb-3">
<label>Doctor Name</label>
<input type="text"
name="doctor_name"
class="form-control"
value="<?php echo $doctor['doctor_name']; ?>">
</div>

<div class="mb-3">
<label>Specialization</label>
<input type="text"
name="specialization"
class="form-control"
value="<?php echo $doctor['specialization']; ?>">
</div>

<div class="mb-3">
<label>Qualification</label>
<input type="text"
name="qualification"
class="form-control"
value="<?php echo $doctor['qualification']; ?>">
</div>

<div class="mb-3">
<label>Experience</label>
<input type="number"
name="experience"
class="form-control"
value="<?php echo $doctor['experience']; ?>">
</div>

<button class="btn btn-primary">
Update Doctor
</button>

</form>

</div>

</body>
</html>