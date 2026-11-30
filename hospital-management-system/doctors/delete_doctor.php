<?php

include("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM doctors WHERE doctor_id='$id'";

if($conn->query($sql)){
    header("Location: view_doctors.php");
    exit();
}
else{
    echo "Error deleting doctor";
}

?>