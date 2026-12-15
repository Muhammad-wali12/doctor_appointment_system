<?php

include("../db/connection.php");

$full_name = $_POST['full_name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO patient
(full_name,age,gender,phone,address,email,password)
VALUES
('$full_name','$age','$gender',
 '$phone','$address','$email','$password')";

mysqli_query($conn,$sql);

header("Location: ../login.php");
exit();
?>