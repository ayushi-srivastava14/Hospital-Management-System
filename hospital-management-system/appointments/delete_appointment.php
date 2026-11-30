<?php

include("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM appointments WHERE appointment_id='$id'";

if($conn->query($sql)){
    header("Location: view_appointments.php");
    exit();
}
else{
    echo "Error deleting appointment";
}

?>