<?php

session_start();

include("config/db.php");

if(isset($_POST['submit']))
{

$email=$_POST['email'];

$password=$_POST['password'];

$stmt=$conn->prepare(
"SELECT * FROM users WHERE email=?"
);

$stmt->bind_param(
"s",
$email
);

$stmt->execute();

$result=$stmt->get_result();

$user=$result->fetch_assoc();

if(
$user &&
password_verify(
$password,
$user['password']
)
)
{

$_SESSION['user']=$user;

header(
"location:dashboard.php"
);

}

else
{

echo "<script>
alert('Wrong Login');
</script>";

}

}

include("includes/header.php");

?>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5 container-card">

<div class="card">

<center>

<i class="fa-solid fa-user-lock icon"></i>

<h2>Login</h2>

</center>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email"
class="form-control mb-3">

<input
type="password"
name="password"
placeholder="Password"
class="form-control mb-3">

<button
name="submit"
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

<?php
include("includes/footer.php");
?>