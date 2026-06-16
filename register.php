<?php

include("config/db.php");

if(isset($_POST['submit']))
{

$name=$_POST['name'];

$email=$_POST['email'];

$password=password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);


/* Check email already exists */

$check=$conn->prepare(
"SELECT email FROM users WHERE email=?"
);

$check->bind_param(
"s",
$email
);

$check->execute();

$result=$check->get_result();


if($result->num_rows>0)
{

echo "<script>

alert('Email already registered');

</script>";

}
else
{

$stmt=$conn->prepare(

"INSERT INTO users
(name,email,password)
VALUES(?,?,?)"

);

$stmt->bind_param(
"sss",
$name,
$email,
$password
);

$stmt->execute();

echo "<script>

alert('Registration Successful');

window.location='login.php';

</script>";

}

}

?>