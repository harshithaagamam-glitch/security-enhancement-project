<?php

include(
"includes/auth.php"
);

include(
"includes/header.php"
);

?>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8 container-card">

<div class="card text-center">

<i class="fa-solid fa-user-shield icon"></i>

<h1>

Welcome

<?php

echo $_SESSION['user']['name'];

?>

</h1>

<h3>

Role:

<?php

echo $_SESSION['user']['role'];

?>

</h3>

<br>

<a
href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</div>

<?php
include("includes/footer.php");
?>