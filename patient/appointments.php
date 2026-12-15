<?php

session_start();

include("../db/connection.php");

$patient_id =
$_SESSION['patient_id'];

$sql = "
SELECT
appointment.*,
doctor.full_name

FROM appointment

JOIN doctor

ON appointment.doctor_id=
doctor.doctor_id

WHERE patient_id='$patient_id'

ORDER BY appointment_date DESC
";

$result =
mysqli_query($conn,$sql);

?>

<h2>My Appointments</h2>

<table border="1">

<tr>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>
<td>
<?php echo $row['full_name']; ?>
</td>

<td>
<?php echo $row['appointment_date']; ?>
</td>

<td>
<?php echo $row['appointment_time']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>
</tr>

<?php } ?>

</table>