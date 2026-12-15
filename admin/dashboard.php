<?php
include("../db/connection.php");

$appointments =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM appointment"
)
);

$patients =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM patient"
)
);

$doctors =
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM doctor"
)
);
?>

<h1>Admin Dashboard</h1>

<p>Total Patients:
<?php echo $patients; ?></p>

<p>Total Doctors:
<?php echo $doctors; ?></p>

<p>Total Appointments:
<?php echo $appointments; ?></p>

<a href="doctors.php">
Manage Doctors
</a>