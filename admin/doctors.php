<?php
include("../db/connection.php");

if(isset($_POST['add']))
{
$name=$_POST['name'];
$specialty=$_POST['specialty'];
$phone=$_POST['phone'];
$email=$_POST['email'];

mysqli_query($conn,
"INSERT INTO doctor
(full_name,specialty,phone,email)

VALUES
('$name','$specialty',
 '$phone','$email')");
}

$result =
mysqli_query(
$conn,
"SELECT * FROM doctor"
);
?>

<h2>Doctors</h2>

<form method="POST">

<input type="text"
name="name"
placeholder="Name">

<input type="text"
name="specialty"
placeholder="Specialty">

<input type="text"
name="phone"
placeholder="Phone">

<input type="email"
name="email"
placeholder="Email">

<button
type="submit"
name="add">
Add Doctor
</button>

</form>

<hr>

<table border="1">

<tr>
<th>Name</th>
<th>Specialty</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['specialty']; ?></td>
</tr>

<?php } ?>

</table>