<?php

session_start();

include("../db/connection.php");

$patient_id = $_SESSION['patient_id'];

$doctor_id =
$_POST['doctor_id'];

$date =
$_POST['appointment_date'];

$time =
$_POST['appointment_time'];

$sql = "INSERT INTO appointment
(patient_id,doctor_id,
appointment_date,
appointment_time,status)

VALUES

('$patient_id',
 '$doctor_id',
 '$date',
 '$time',
 'Pending')";

mysqli_query($conn,$sql);

header(
"Location: ../patient/appointments.php"
);