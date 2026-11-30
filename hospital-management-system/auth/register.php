<?php

include("../config/db.php");

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if($password != $confirm_password){
    die("Passwords do not match");
}

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = "INSERT INTO users
(fullname,email,username,password)
VALUES
('$fullname','$email','$username','$hashed_password')";

if($conn->query($sql)){
    echo "Registration Successful!";
}else{
    echo $conn->error;
}

?>