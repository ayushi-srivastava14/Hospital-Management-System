<?php

include("../config/db.php");

if(isset($_POST['bill_id'])){

    $id = $_POST['bill_id'];
    $patient_name = $_POST['patient_name'];
    $amount = $_POST['amount'];
    $payment_status = $_POST['payment_status'];

    $sql = "UPDATE bills
            SET patient_name='$patient_name',
                amount='$amount',
                payment_status='$payment_status'
            WHERE bill_id='$id'";

    if($conn->query($sql)){
        header("Location: view_bill.php");
        exit();
    }
}

$id = $_GET['id'];

$result = $conn->query(
"SELECT * FROM bills WHERE bill_id='$id'"
);

$bill = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Bill</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Bill</h2>

<form method="POST">

<input
type="hidden"
name="bill_id"
value="<?php echo $bill['bill_id']; ?>">

<div class="mb-3">
<label>Patient Name</label>
<input
type="text"
name="patient_name"
class="form-control"
value="<?php echo $bill['patient_name']; ?>">
</div>

<div class="mb-3">
<label>Amount</label>
<input
type="number"
step="0.01"
name="amount"
class="form-control"
value="<?php echo $bill['amount']; ?>">
</div>

<div class="mb-3">
<label>Payment Status</label>

<select name="payment_status" class="form-control">

<option <?php if($bill['payment_status']=="Paid") echo "selected"; ?>>
Paid
</option>

<option <?php if($bill['payment_status']=="Pending") echo "selected"; ?>>
Pending
</option>

</select>

</div>

<button class="btn btn-primary">
Update Bill
</button>

<a href="view_bill.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</body>
</html>