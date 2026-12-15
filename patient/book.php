<?php
session_start();
include("../db/connection.php");

$doctors = mysqli_query($conn,
"SELECT * FROM doctor");
?>

<h2>Book Appointment</h2>

<form action="../actions/appointment_action.php"
method="POST">

<select name="doctor_id">

<?php
while($doctor=mysqli_fetch_assoc($doctors)){
?>

<option value="<?php echo $doctor['doctor_id']; ?>">
<?php echo $doctor['full_name']; ?>
(<?php echo $doctor['specialty']; ?>)
</option>

<?php } ?>

</select>

<br><br>

<input type="date"
name="appointment_date"
required>

<input type="time"
name="appointment_time"
required>

<br><br>

<button type="submit">
Book Appointment
</button>

</form>