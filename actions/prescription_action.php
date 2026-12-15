<?php

include("../db/connection.php");

$appointment_id =
$_POST['appointment_id'];

$notes =
$_POST['notes'];

$date =
date("Y-m-d");

$sql = "
INSERT INTO prescription
(
appointment_id,
prescription_date,
notes
)

VALUES
(
'$appointment_id',
'$date',
'$notes'
)
";

mysqli_query($conn,$sql);

header(
"Location: ../doctor/dashboard.php"
);