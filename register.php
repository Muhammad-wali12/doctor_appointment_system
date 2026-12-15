<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Patient Registration</h2>

<form action="actions/register_action.php" method="POST">

<input type="text"
name="full_name"
placeholder="Full Name"
required>

<input type="number"
name="age"
placeholder="Age">

<select name="gender">
<option>Male</option>
<option>Female</option>
</select>

<input type="text"
name="phone"
placeholder="Phone">

<input type="text"
name="address"
placeholder="Address">

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button type="submit">
Register
</button>

</form>

</body>
</html>