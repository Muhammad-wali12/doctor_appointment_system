<?php

include("../db/connection.php");

$appointment_id =
$_GET['id'];

?>

<h2>Add Prescription</h2>

<form action="../actions/prescription_action.php"
method="POST">

<input
type="hidden"
name="appointment_id"
value="<?php echo $appointment_id; ?>">

<textarea
name="notes"
placeholder="Prescription Notes">
</textarea>

<br><br>

<button type="submit">
Save Prescription
</button>

</form>