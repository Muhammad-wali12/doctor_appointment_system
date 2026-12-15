<?php
session_start();

if(!isset($_SESSION['patient_id'])){
    header("Location: ../login.php");
    exit();
}
?>

<h2>Welcome
<?php echo $_SESSION['full_name']; ?>
</h2>

<a href="doctors.php">View Doctors</a><br>
<a href="book.php">Book Appointment</a><br>
<a href="appointments.php">My Appointments</a><br>