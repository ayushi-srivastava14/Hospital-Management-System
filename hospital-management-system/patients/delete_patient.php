<?php

include("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM patients WHERE patient_id='$id'";

if($conn->query($sql)){
    header("Location: ../dashboard.php");
    exit();
}
else{
    echo "Error deleting patient";
}

?>