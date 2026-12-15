<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "doctor_appointment_system";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>