<?php

session_start();

include("../db/connection.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM patient
WHERE email='$email'
AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1){

$row = mysqli_fetch_assoc($result);

$_SESSION['patient_id']
= $row['patient_id'];

$_SESSION['full_name']
= $row['full_name'];

header("Location: ../patient/dashboard.php");
}
else{
echo "Invalid Login";
}
?>