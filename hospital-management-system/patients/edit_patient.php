<?php

include("../config/db.php");
if(isset($_POST['patient_id'])){

    $id = $_POST['patient_id'];
    $name = $_POST['patient_name'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $disease = $_POST['disease'];

 $sql = "UPDATE patients
SET
patient_name='$name',
age='$age',
contact='$contact',
disease='$disease'
WHERE patient_id='$id'";

    if($conn->query($sql)){
        header("Location: ../dashboard.php");
        exit();
    }
}

$id = $_GET['id'];

$result = $conn->query(
"SELECT * FROM patients WHERE patient_id='$id'"
);

$patient = $result->fetch_assoc();

?>


<!DOCTYPE html>
<html>

<head>

<title>Edit Patient</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Patient</h2>

<form method="POST">

<input type="hidden"
name="patient_id"
value="<?php echo $patient['patient_id']; ?>">

<div class="mb-3">

<label>Patient Name</label>

<input
type="text"
name="patient_name"
class="form-control"
value="<?php echo $patient['patient_name']; ?>">

</div>

<div class="mb-3">

<label>Age</label>

<input
type="number"
name="age"
class="form-control"
value="<?php echo $patient['age']; ?>">

</div>

<div class="mb-3">

<label>Contact Number</label>

<input
type="text"
name="contact"
class="form-control"
value="<?php echo $patient['contact']; ?>">

</div>

<div class="mb-3">

<label>Disease</label>

<input
type="text"
name="disease"
class="form-control"
value="<?php echo $patient['disease']; ?>">

</div>

<button
class="btn btn-primary">
Update Patient
</button>

</form>

</div>

</body>
</html>