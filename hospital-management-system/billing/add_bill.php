<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

if(isset($_POST['save'])){

    $patient_name = $_POST['patient_name'];
    $amount = $_POST['amount'];
    $payment_status = $_POST['payment_status'];

    $sql = "INSERT INTO bills
            (patient_name, amount, payment_status)
            VALUES
            ('$patient_name','$amount','$payment_status')";

        if($conn->query($sql)){
    header("Location: view_bills.php");
    exit();
}
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Bill</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Bill</h2>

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
<label>Amount</label>
<input
type="number"
step="0.01"
name="amount"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Payment Status</label>

<select name="payment_status" class="form-control">

<option>Paid</option>
<option>Pending</option>

</select>

</div>

<button
type="submit"
name="save"
class="btn btn-success">
Save Bill
</button>

<a href="view_bills.php"
class="btn btn-secondary">
Back
</a>

</form>

</div>

</body>
</html>