<?php

session_start();

include("../config/db.php");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";

$result = $conn->query($sql);

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    if(password_verify($password, $user['password'])){

        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['username'] = $user['username'];

        header("Location: ../dashboard.php");
        exit();

    }else{

        echo "Wrong Password";

    }

}else{

    echo "User Not Found";

}

?>