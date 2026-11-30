<?php

session_start();

if(!isset($_SESSION['fullname'])){
    header("Location: ../index.php");
    exit();
}

include("../config/db.php");

?>

<!DOCTYPE html>
<html>

<head>

<title>Billing Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="container mt-4">

<h2>
<i class="bi bi-receipt"></i>
Billing Management
</h2>

<a href="add_bill.php"
class="btn btn-success mb-3">

<i class="bi bi-plus-circle"></i>
Add Bill

</a>


<form method="GET" class="mb-3">

<input
type="text"
name="search"
class="form-control"
placeholder="🔍 Search Bill by Patient Name"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

</form>

<table class="table table-striped table-hover">

<tr class="table-primary">

<th>ID</th>
<th>Patient Name</th>
<th>Amount</th>
<th>Payment Status</th>
<th>Actions</th>

</tr>

<?php

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = $_GET['search'];

    $result = $conn->query(
    "SELECT * FROM bills
     WHERE patient_name LIKE '%$search%'"
    );

}else{

    $result = $conn->query(
    "SELECT * FROM bills"
    );

}

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['bill_id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td>₹<?php echo $row['amount']; ?></td>

<td>

<?php

if($row['payment_status']=="Paid"){
    echo "<span class='badge bg-success'>Paid</span>";
}
else{
    echo "<span class='badge bg-danger'>Unpaid</span>";
}

?>

</td>

<td>

<a href="edit_bill.php?id=<?php echo $row['bill_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_bill.php?id=<?php echo $row['bill_id']; ?>"
class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="../dashboard.php"
class="btn btn-secondary">
Back to Dashboard
</a>

</div>

</body>
</html>