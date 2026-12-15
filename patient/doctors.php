<?php
session_start();
include("../db/connection.php");

$result = mysqli_query($conn,
"SELECT * FROM doctor");
?>

<h2>Available Doctors</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Specialty</th>
    <th>Phone</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['specialty']; ?></td>
    <td><?php echo $row['phone']; ?></td>
</tr>

<?php } ?>

</table>