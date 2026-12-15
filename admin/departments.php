<?php

include("../db/connection.php");

if(isset($_POST['add']))
{
$name=$_POST['name'];
$location=$_POST['location'];

mysqli_query($conn,
"INSERT INTO department
(name,location)

VALUES
('$name','$location')");
}

$result =
mysqli_query(
$conn,
"SELECT * FROM department"
);
?>

<h2>Departments</h2>

<form method="POST">

<input type="text"
name="name"
placeholder="Department Name">

<input type="text"
name="location"
placeholder="Location">

<button
type="submit"
name="add">
Add Department
</button>

</form>

<hr>

<table border="1">

<tr>
<th>Name</th>
<th>Location</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['location']; ?></td>
</tr>

<?php } ?>

</table>