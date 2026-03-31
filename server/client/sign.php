<?php

if(isset($_POST['username']) && isset($_POST['password'])){

$username = $_POST['username'];
$password = $_POST['password'];

$correct_user="admin";
$correct_pass="1234";

if($username == $correct_user && $password == $correct_pass){

setcookie("user",$username,time()+3600,"/");

header("Location: index.php");
exit();

}
else{
$error="Invalid username or password.";
}

}

?>
<style>
body{
height:100vh;
background: linear-gradient(to right,#ff7e5f,#feb47b);

}

.login-box{
width:350px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 10px rgba(0,0,0,0.2);


}
.box{
display:flex;
justify-content:center;
align-items:center;

}

</style>

<div class="box mt-5">
<div class="login-box">

<h3 class="text-center mb-4">Food Order Login</h3>

<form method="POST" action="index.php">

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" class="form-control" name="username" placeholder="Enter email">
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" class="form-control" name="password" placeholder="Enter password">
</div>

<button type="submit" class="btn btn-danger w-100">Sign In</button>

<p class="text-center mt-3">
Don't have account? 
<a href="#">Register</a>
</p>

</form>

</div>
</div>

    