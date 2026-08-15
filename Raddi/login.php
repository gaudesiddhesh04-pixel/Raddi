<?php
session_start();

include "database.php";

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$sql);

$user=mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){

$_SESSION['user']=$user['name'];

header("Location: index.php");

}else{

echo "<script>
alert('Invalid login');
window.location.href='login.html';
</script>";

}
?>