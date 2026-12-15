<?php

include("../db/connection.php");

$sql = "
SELECT
appointment.*,
patient.full_name

FROM appointment

JOIN patient

ON appointment.patient_id=
patient.patient_id
";

$result =
mysqli_query($conn,$sql);

?>

<h2>Doctor Dashboard</h2>

<table border="1">

<tr>
<th>Patient</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Prescription</th>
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

<td>

<a href="prescription.php?id=
<?php echo $row['appointment_id']; ?>">
Add
</a>

</td>

</tr>

<?php } ?>

</table>